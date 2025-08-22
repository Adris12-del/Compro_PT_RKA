<?php

namespace App\Http\Controllers;

use App\Models\ForumReply;
use App\Models\ForumTopic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Attachment;
use App\Models\AttachmentRelation;
use App\Models\ForumReplyEdit;
use App\Models\ForumCategory;
use App\Models\SharedContact;
use App\Models\SharedLocation;
use App\Models\Notification;
use App\Models\Poll;
use App\Models\PollOption;
use App\Models\PollVote;
use App\Models\PollRelation;

class ForumReplyController extends Controller
{
    public function storeReply(Request $request, ForumTopic $topic)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login dulu.');
        }

        $validated = $request->validate([
            'konten' => 'nullable|string',
            'parent_id' => 'nullable|exists:forum_replies,id',
            'attachments.*' => 'file|max:10240',
            'location.lat' => 'nullable|numeric',
            'location.lng' => 'nullable|numeric',
            'location.nama' => 'nullable|string|max:255',
            'contact.nama_kontak' => 'nullable|string|max:255',
            'contact.nomor_telepon' => 'nullable|string|max:20',
            'contact.email' => 'nullable|email',
            'poll.pertanyaan' => 'nullable|string|max:500',
            'poll.options' => 'array',
            'poll.options.*' => 'string|max:255',
        ]);

        // Simpan balasan utama
        $reply = ForumReply::create([
            'topic_id' => $topic->id,
            'user_id' => $user->id,
            'parent_id' => $validated['parent_id'] ?? null,
            'konten' => $validated['konten'] ?? '',
        ]);

        // Upload files
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('forum/attachments', 'public');
                $attachment = Attachment::create([
                    'filename' => basename($path),
                    'original_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                    'file_type' => $file->getType() ?? 'other',
                    'uploaded_by' => $user->id,
                ]);

                AttachmentRelation::create([
                    'attachment_id' => $attachment->id,
                    'attachable_type' => ForumReply::class,
                    'attachable_id' => $reply->id,
                ]);
            }
        }

        // Lokasi
        if (!empty($validated['location']['lat']) && !empty($validated['location']['lng'])) {
            SharedLocation::create([
                'user_id' => $user->id,
                'nama_lokasi' => $validated['location']['nama'] ?? null,
                'latitude' => $validated['location']['lat'],
                'longitude' => $validated['location']['lng'],
                'shareable_type' => ForumReply::class,
                'shareable_id' => $reply->id,
            ]);
        }

        // Kontak
        if (!empty($validated['contact']['nama_kontak'])) {
            SharedContact::create([
                'user_id' => $user->id,
                'nama_kontak' => $validated['contact']['nama_kontak'],
                'nomor_telepon' => $validated['contact']['nomor_telepon'] ?? null,
                'email' => $validated['contact']['email'] ?? null,
                'shareable_type' => ForumReply::class,
                'shareable_id' => $reply->id,
            ]);
        }

        // Polling (hanya moderator/admin)
        if ($user->role_id <= 2 && !empty($validated['poll']['pertanyaan'])) {
            $poll = Poll::create([
                'pertanyaan' => $validated['poll']['pertanyaan'],
                'creator_id' => $user->id,
            ]);

            foreach ($validated['poll']['options'] as $i => $option) {
                PollOption::create([
                    'poll_id' => $poll->id,
                    'teks_opsi' => $option,
                    'urutan' => $i,
                ]);
            }

            PollRelation::create([
                'poll_id' => $poll->id,
                'pollable_type' => ForumReply::class,
                'pollable_id' => $reply->id,
            ]);
        }

        return back()->with('success', 'Balasan berhasil ditambahkan!');
    }

}
