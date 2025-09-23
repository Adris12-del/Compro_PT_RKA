<?php
// app/Http/Controllers/ForumController.php

namespace App\Http\Controllers;

use App\Models\ForumMessage;
use App\Models\ForumSetting;
use App\Models\ForumBan;
use App\Models\ForumPoll;
use App\Models\ForumPollVote;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
class ForumController extends Controller
{

    // ...

    /*************  ✨ Windsurf Command ⭐  *************/
    /**
     * Force logout user.
     *
     * Jika session driver = database maka hapus semua sesi user tsb.
     * Jika pakai Sanctum untuk API maka revoke token.
     *
     * @param  User  $user
     * @return void
     */
    /*******  7ff03395-d7b1-446b-9072-2f5a386e3ade  *******/
    protected function forceLogoutUser(User $user): void
    {
        // Jika session driver = database → hapus semua sesi user tsb
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->id)->delete();
        }
        // Jika pakai Sanctum untuk API → revoke token
        if (class_exists(\Laravel\Sanctum\PersonalAccessToken::class)) {
            \Laravel\Sanctum\PersonalAccessToken::where('tokenable_id', $user->id)->delete();
        }
    }

    private function banPayload(ForumBan $ban): array
    {
        return [
            'type' => $ban->ban_type === 'permanent' ? 'permanent'
                : ($ban->ban_type === 'kick' ? 'kick' : 'temporary'),
            'reason' => $ban->reason,
            'expires_at' => $ban->expires_at?->toISOString(),
            'expires_at_local' => $ban->expires_at?->format('Y-m-d H:i:s'),
            'remaining_seconds' => $ban->expires_at
                ? now()->diffInSeconds($ban->expires_at, false) : null,
        ];
    }

    public function __construct()
    {
        $this->middleware('auth');
    }

    // Mengambil pesan forum
    // Mengambil pesan forum
    public function getMessages(Request $request): JsonResponse
    {
        $user = Auth::user();

        if ($user->isBannedFromForum()) {
            $ban = ForumBan::where('user_id', $user->id)
                ->where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                })->latest('id')->first();

            return response()->json([
                'status' => 'error',
                'message' => 'Anda telah di-ban dari forum',
                'ban' => $ban ? $this->banPayload($ban) : null,
                'data' => []
            ], 403);
        }

        $settings = ForumSetting::current();
        if (!$settings->is_open && !$user->canModerateForum()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Forum sedang ditutup',
                'data' => []
            ], 403);
        }

        $messages = ForumMessage::with([
            'user',
            'replyTo.user',
            'poll',
            // ⬇️ tambahkan ini (eager load minimal kolom yang dipakai)
            'reactions:id,message_id,user_id,emoji',
        ])
            ->active()
            ->orderBy('created_at', 'asc')
            ->limit(50)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $messages->map(function ($message) use ($user) {
                return $this->formatMessage($message, $user);
            })
        ]);
    }


    // Mengirim pesan
    public function sendMessage(Request $request): JsonResponse
    {
        $user = Auth::user();

        // 1) Guard awal
        if ($user->isBannedFromForum()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda telah di-ban dari forum',
            ], 403);
        }

        $settings = ForumSetting::current();
        if (!$settings->is_open && !$user->canModerateForum()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Forum sedang ditutup',
            ], 403);
        }

        // 2) Validasi input
        $validator = Validator::make($request->all(), [
            'message' => 'nullable|string|max:1000',
            'message_type' => 'required|in:text,image,document,voice,contact,location,poll,video',
            'attachment' => 'nullable|file|max:10240', // 10MB
            'reply_to_id' => 'nullable|exists:forum_messages,id',
            'metadata' => 'nullable|array',

            // khusus poll
            'poll_question' => 'required_if:message_type,poll|string|max:255',
            'poll_options' => 'required_if:message_type,poll|array|min:2|max:10',
            'poll_options.*' => 'string|max:100',
            'poll_multiple_choice' => 'boolean',
            'poll_expires_at' => 'nullable|date|after:now',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak valid',
                'errors' => $validator->errors(),
            ], 422);
        }

        // 3) Validasi kebijakan settings
        if ($request->hasFile('attachment') && !$settings->allow_attachments && !$user->canModerateForum()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Attachment tidak diizinkan',
            ], 403);
        }
        if ($request->message_type === 'poll' && !$settings->allow_polls && !$user->canModerateForum()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Poll tidak diizinkan',
            ], 403);
        }

        // 4) Guard minimal konten sesuai tipe
        $type = $request->message_type;
        if (in_array($type, ['image', 'document', 'voice', 'video']) && !$request->hasFile('attachment')) {
            return response()->json([
                'status' => 'error',
                'message' => 'File wajib dikirim untuk tipe ' . $type,
            ], 422);
        }
        if ($type === 'text' && !$request->filled('message')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pesan teks tidak boleh kosong',
            ], 422);
        }

        // 5) Upload (sekali saja) + metadata
        $attachmentPath = null;
        $meta = (array) $request->input('metadata', []);
        $attachmentPath = null;

        // Ambil metadata dari 'metadata' atau fallback 'attachment_data' (boleh string JSON)
        $metaInput = $request->input('metadata', $request->input('attachment_data', []));
        if (is_string($metaInput)) {
            $decoded = json_decode($metaInput, true);
            $meta = json_last_error() === JSON_ERROR_NONE ? (array) $decoded : [];
        } else {
            $meta = (array) $metaInput;
        }
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');

            $folder = match ($type) {
                'image' => 'forum/images',
                'voice' => 'forum/voices',
                'video' => 'forum/videos',
                default => 'forum/docs',

            };

            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $attachmentPath = $file->storeAs($folder, $filename, 'public');

            $meta = array_merge($meta, [
                'filename' => $file->getClientOriginalName(),
                'mime' => $file->getClientMimeType(),
                'size' => $file->getSize(),
            ]);
        }

        // 6) Create message (sekali saja)
        $message = ForumMessage::create([
            'user_id' => $user->id,
            'message' => $request->message,
            'message_type' => $type,
            'attachment' => $attachmentPath,
            'reply_to_id' => $request->reply_to_id,
            'metadata' => $meta,
        ]);

        // 7) Jika poll, buat record poll
        if ($type === 'poll') {
            $pollData = [
                'message_id' => $message->id,
                'question' => $request->poll_question,
                'options' => $request->poll_options,
                'multiple_choice' => $request->boolean('poll_multiple_choice'),
                'expires_at' => $request->poll_expires_at ? Carbon::parse($request->poll_expires_at) : null,
            ];
            ForumPoll::create($pollData);
            $message->load(['user', 'replyTo.user', 'poll', 'reactions']);
        }



        return response()->json([
            'status' => 'success',
            'message' => 'Pesan berhasil dikirim',
            'data' => $this->formatMessage($message, $user),
        ]);
    }
    // --- Buat poll baru (dipanggil dari modal "Create a poll")
    public function createPoll(Request $request): JsonResponse
    {
        $user = Auth::user();

        // ban / forum tutup
        if ($user->isBannedFromForum()) {
            return response()->json(['status' => 'error', 'message' => 'Anda telah di-ban dari forum'], 403);
        }
        $settings = ForumSetting::current();
        if (!$settings->is_open && !$user->canModerateForum()) {
            return response()->json(['status' => 'error', 'message' => 'Forum sedang ditutup'], 403);
        }
        if (!$settings->allow_polls && !$user->canModerateForum()) {
            return response()->json(['status' => 'error', 'message' => 'Poll tidak diizinkan'], 403);
        }

        // validasi
        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'options' => ['required', 'array', 'min:2', 'max:10'],
            'options.*' => ['required', 'string', 'max:100'],
            'multiple_choice' => ['sometimes', 'boolean'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        // buat 1 pesan dengan type "poll" + record poll
        return DB::transaction(function () use ($user, $data) {
            $msg = ForumMessage::create([
                'user_id' => $user->id,
                'message' => null,
                'message_type' => 'poll',
                'metadata' => [],
            ]);

            $poll = ForumPoll::create([
                'message_id' => $msg->id,
                'question' => $data['question'],
                'options' => array_values($data['options']),
                'multiple_choice' => (bool) ($data['multiple_choice'] ?? false),
                'expires_at' => isset($data['expires_at']) ? Carbon::parse($data['expires_at']) : null,
            ]);

            // siapkan payload message seperti biasa
            $msg->load(['user', 'replyTo.user', 'poll', 'reactions']);

            return response()->json([
                'status' => 'success',
                'message' => 'Poll berhasil dibuat',
                'data' => $this->formatMessage($msg, $user),
            ]);
        });
    }

    // --- Vote poll
    public function votePoll(Request $request, ForumPoll $poll): JsonResponse
    {
        $user = Auth::user();

        if ($user->isBannedFromForum()) {
            return response()->json(['status' => 'error', 'message' => 'Anda telah di-ban dari forum'], 403);
        }
        if ($poll->isExpired()) {
            return response()->json(['status' => 'error', 'message' => 'Poll sudah berakhir'], 422);
        }

        // batas index sesuai jumlah opsi
        $maxIndex = max(0, count($poll->options ?? []) - 1);

        $validated = $request->validate([
            'option_indexes' => ['required', 'array', 'min:1'],
            'option_indexes.*' => ['integer', 'min:0', 'max:' . $maxIndex],
        ]);

        // single vs multiple choice
        $indexes = array_values($validated['option_indexes']);
        if (!$poll->multiple_choice) {
            $indexes = [$indexes[0]];
        }

        return DB::transaction(function () use ($poll, $user, $indexes) {
            // untuk single choice: hapus suara lama user agar ganti pilihan
            if (!$poll->multiple_choice) {
                ForumPollVote::where('poll_id', $poll->id)
                    ->where('user_id', $user->id)
                    ->delete();
            }

            // sisipkan suara baru (hindari duplikat)
            $already = ForumPollVote::where('poll_id', $poll->id)
                ->where('user_id', $user->id)
                ->pluck('option_index')
                ->all();

            $toInsert = array_diff($indexes, $already);
            $rows = [];
            foreach ($toInsert as $idx) {
                $rows[] = [
                    'poll_id' => $poll->id,
                    'user_id' => $user->id,
                    'option_index' => (int) $idx,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            if ($rows) {
                ForumPollVote::insert($rows);
            }

            // kembalikan data poll yang sudah ter-update
            $poll->refresh();
            $message = $poll->message()->with(['user', 'replyTo.user', 'poll', 'reactions'])->first();

            return response()->json([
                'status' => 'success',
                'message' => 'Vote tersimpan',
                'data' => $this->formatMessage($message, $user), // supaya frontend bisa render ulang bubble poll
            ]);
        });
    }

    // FITUR MODERATOR

    // Hapus pesan (soft delete)
    public function deleteMessage(Request $request, ForumMessage $message): JsonResponse
    {
        $user = Auth::user();

        if (!$message->canBeDeletedBy($user)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki izin untuk menghapus pesan ini'
            ], 403);
        }

        $message->update([
            'is_deleted' => true,
            'deleted_by' => $user->id,
            'deleted_at' => now()
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Pesan berhasil dihapus'
        ]);
    }

    // Tutup/buka forum
    public function toggleForum(Request $request): JsonResponse
    {
        $user = Auth::user();

        if (!$user->canModerateForum()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki izin moderator'
            ], 403);
        }

        $settings = ForumSetting::current();
        $settings->update([
            'is_open' => !$settings->is_open
        ]);

        return response()->json([
            'status' => 'success',
            'message' => $settings->is_open ? 'Forum dibuka' : 'Forum ditutup',
            'data' => ['is_open' => $settings->is_open]
        ]);
    }

    // Kick user
    public function kickUser(Request $request, User $User): JsonResponse
    {
        $user = Auth::user();

        if (!$user->canModerateForum()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki izin moderator'
            ], 403);
        }

        if ($User->canModerateForum()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tidak dapat kick admin/moderator'
            ], 403);
        }

        ForumBan::create([
            'user_id' => $User->id,
            'banned_by' => $user->id,
            'reason' => $request->reason ?? 'Kicked from forum',
            'ban_type' => 'kick',
            'expires_at' => now()->addMinutes(5),
            'is_active' => true
        ]);

        $this->forceLogoutUser($User);

        return response()->json(['status' => 'success', 'message' => 'User berhasil di-kick']);

    }

    // Ban user
    public function banUser(Request $request, User $User): JsonResponse
    {
        $user = Auth::user();

        if (!$user->canModerateForum()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki izin moderator'
            ], 403);
        }

        if ($User->canModerateForum()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tidak dapat ban admin/moderator'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'ban_type' => 'required|in:temporary,permanent',
            'duration_hours' => 'required_if:ban_type,temporary|integer|min:1|max:8760', // Max 1 tahun
            'reason' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak valid',
                'errors' => $validator->errors()
            ], 422);
        }

        // Nonaktifkan ban yang sudah ada
        ForumBan::where('user_id', $User->id)
            ->where('is_active', true)
            ->update(['is_active' => false]);

        $expiresAt = null;
        if ($request->ban_type === 'temporary') {
            $expiresAt = now()->addHours($request->duration_hours);
        }

        $ban = ForumBan::create([
            'user_id' => $User->id,
            'banned_by' => $user->id,
            'reason' => $request->reason ?? 'Banned from forum',
            'ban_type' => $request->ban_type,
            'expires_at' => $expiresAt,
            'is_active' => true
        ]);

        $this->forceLogoutUser($User);

        return response()->json([
            'status' => 'success',
            'message' => 'User berhasil di-ban',
            'ban' => $this->banPayload($ban),
        ]);

    }

    // Unban user
    public function unbanUser(Request $request, User $User): JsonResponse
    {
        $user = Auth::user();

        if (!$user->canModerateForum()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki izin moderator'
            ], 403);
        }

        ForumBan::where('user_id', $User->id)
            ->where('is_active', true)
            ->update(['is_active' => false]);

        return response()->json([
            'status' => 'success',
            'message' => 'User berhasil di-unban'
        ]);
    }

    // Update forum settings
    public function updateSettings(Request $request): JsonResponse
    {
        $user = Auth::user();

        if (!$user->canModerateForum()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki izin moderator'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'max_users' => 'nullable|integer|min:10|max:1000',
            'allow_attachments' => 'boolean',
            'allow_polls' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak valid',
                'errors' => $validator->errors()
            ], 422);
        }

        $settings = ForumSetting::current();
        $settings->update($request->only(['max_users', 'allow_attachments', 'allow_polls']));

        return response()->json([
            'status' => 'success',
            'message' => 'Pengaturan berhasil diupdate',
            'data' => $settings
        ]);
    }

    // Helper method untuk format pesan
    private function formatMessage(ForumMessage $message, User $currentUser): array
    {
        $data = [
            'id' => $message->id,
            'message' => $message->message,
            'message_type' => $message->message_type,
            'metadata' => $message->metadata,
            'attachment_url' => $message->attachment_url,
            'user' => [
                'id' => $message->user->id,
                'name' => $message->user->name,
                'role_id' => $message->user->role_id,
                'is_admin' => $message->user->isAdmin(),
                'is_moderator' => $message->user->isModerator()
            ],
            'reply_to' => $message->replyTo ? [
                'id' => $message->replyTo->id,
                'message' => Str::limit($message->replyTo->message, 50),
                'user_name' => $message->replyTo->user->name
            ] : null,
            'created_at' => $message->created_at->toISOString(),
            'formatted_time' => $message->formatted_created_at,
            'can_delete' => $message->canBeDeletedBy($currentUser)
        ];

        // Tambahkan data poll jika ada
        if ($message->poll) {
            $poll = $message->poll;
            $data['poll'] = [
                'id' => $poll->id,
                'question' => $poll->question,
                'options' => $poll->options,
                'multiple_choice' => $poll->multiple_choice,
                'expires_at' => $poll->expires_at?->toISOString(),
                'is_expired' => $poll->isExpired(),
                'vote_counts' => $poll->vote_counts,
                'total_votes' => $poll->total_votes,
                'user_votes' => $poll->getUserVotes($currentUser),
                'has_voted' => $poll->hasUserVoted($currentUser)
            ];
        }

        // ⬇️ Tambahkan reactions ke payload
        $reactionsCollection = $message->relationLoaded('reactions')
            ? $message->reactions
            : \App\Models\MessageReaction::where('message_id', $message->id)
                ->get(['emoji', 'user_id']);

        $data['reactions'] = $reactionsCollection->map(fn($r) => [
            'emoji' => $r->emoji,
            'user_id' => $r->user_id,
        ])->values();

        return $data;
    }


    // Mendapatkan statistik forum
    public function getStats(): JsonResponse
    {
        $user = Auth::user();

        if (!$user->canModerateForum()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki izin moderator'
            ], 403);
        }

        $stats = [
            'total_messages' => ForumMessage::active()->count(),
            'messages_today' => ForumMessage::active()->whereDate('created_at', today())->count(),
            'total_users' => User::count(),
            'banned_users' => ForumBan::active()->count(),
            'active_polls' => ForumPoll::whereHas('message', function ($query) {
                $query->where('is_deleted', false);
            })->where(function ($query) {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })->count(),
            'forum_settings' => ForumSetting::current()
        ];

        return response()->json([
            'status' => 'success',
            'data' => $stats
        ]);
    }

    // Mendapatkan daftar user yang di-ban
    public function getBannedUsers(): JsonResponse
    {
        $user = Auth::user();

        if (!$user->canModerateForum()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki izin moderator'
            ], 403);
        }

        $bannedUsers = ForumBan::with(['user', 'bannedBy'])
            ->active()
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($ban) {
                return [
                    'id' => $ban->id,
                    'user' => [
                        'id' => $ban->user->id,
                        'name' => $ban->user->name,
                        'email' => $ban->user->email
                    ],
                    'banned_by' => [
                        'id' => $ban->bannedBy->id,
                        'name' => $ban->bannedBy->name
                    ],
                    'reason' => $ban->reason,
                    'ban_type' => $ban->ban_type,
                    'expires_at' => $ban->expires_at?->toISOString(),
                    'remaining_time' => $ban->remaining_time,
                    'created_at' => $ban->created_at->toISOString()
                ];
            });

        return response()->json([
            'status' => 'success',
            'data' => $bannedUsers
        ]);
    }

    // Mendapatkan log aktivitas moderator
    public function getModeratorLogs(): JsonResponse
    {
        $user = Auth::user();

        if (!$user->canModerateForum()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki izin moderator'
            ], 403);
        }

        // Log pesan yang dihapus
        $deletedMessages = ForumMessage::with(['user', 'deletedBy'])
            ->where('is_deleted', true)
            ->orderBy('deleted_at', 'desc')
            ->limit(20)
            ->get()
            ->map(function ($message) {
                return [
                    'type' => 'message_deleted',
                    'message' => Str::limit($message->message, 100),
                    'user' => $message->user->name,
                    'deleted_by' => $message->deletedBy->name,
                    'deleted_at' => $message->deleted_at->toISOString()
                ];
            });

        // Log ban
        $banLogs = ForumBan::with(['user', 'bannedBy'])
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get()
            ->map(function ($ban) {
                return [
                    'type' => 'user_banned',
                    'user' => $ban->user->name,
                    'banned_by' => $ban->bannedBy->name,
                    'ban_type' => $ban->ban_type,
                    'reason' => $ban->reason,
                    'created_at' => $ban->created_at->toISOString()
                ];
            });

        $logs = collect()
            ->merge($deletedMessages)
            ->merge($banLogs)
            ->sortByDesc('created_at')
            ->take(30)
            ->values();

        return response()->json([
            'status' => 'success',
            'data' => $logs
        ]);
    }

    // Broadcast message (hanya admin)
    public function broadcastMessage(Request $request): JsonResponse
    {
        $user = Auth::user();

        if (!$user->isAdmin()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Hanya admin yang dapat broadcast pesan'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'message' => 'required|string|max:1000',
            'message_type' => 'in:text,announcement',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak valid',
                'errors' => $validator->errors()
            ], 422);
        }

        $message = ForumMessage::create([
            'user_id' => $user->id,
            'message' => $request->message,
            'message_type' => $request->message_type ?? 'text',
            'metadata' => [
                'is_broadcast' => true,
                'broadcast_at' => now()->toISOString()
            ]
        ]);

        $message->load(['user', 'replyTo.user', 'poll', 'reactions']); // ⬅️ tambah ini

        return response()->json([
            'status' => 'success',
            'message' => 'Pesan broadcast berhasil dikirim',
            'data' => $this->formatMessage($message, $user)
        ]);
    }

    // Clear chat history (hanya admin)
    public function clearChat(): JsonResponse
    {
        $user = Auth::user();

        if (!$user->isAdmin()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Hanya admin yang dapat menghapus seluruh chat'
            ], 403);
        }

        // Soft delete semua pesan
        ForumMessage::where('is_deleted', false)->update([
            'is_deleted' => true,
            'deleted_by' => $user->id,
            'deleted_at' => now()
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Seluruh chat berhasil dihapus'
        ]);
    }

    // Export chat history (hanya admin)
    public function exportChat(Request $request): JsonResponse
    {
        $user = Auth::user();

        if (!$user->isAdmin()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Hanya admin yang dapat export chat'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'include_deleted' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak valid',
                'errors' => $validator->errors()
            ], 422);
        }

        $query = ForumMessage::with(['user', 'replyTo.user']);

        if (!$request->boolean('include_deleted')) {
            $query->where('is_deleted', false);
        }

        if ($request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $messages = $query->orderBy('created_at', 'asc')->get();

        $exportData = $messages->map(function ($message) {
            return [
                'id' => $message->id,
                'user' => $message->user->name,
                'message' => $message->message,
                'type' => $message->message_type,
                'reply_to' => $message->replyTo ? $message->replyTo->user->name . ': ' . Str::limit($message->replyTo->message, 50) : null,
                'created_at' => $message->created_at->format('Y-m-d H:i:s'),
                'is_deleted' => $message->is_deleted,
                'deleted_by' => $message->is_deleted ? optional($message->deletedBy)->name : null
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => [
                'messages' => $exportData,
                'total_count' => $messages->count(),
                'export_date' => now()->format('Y-m-d H:i:s')
            ]
        ]);
    }
}