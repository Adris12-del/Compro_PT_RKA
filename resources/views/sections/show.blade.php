@extends('layout.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white h-[90vh] flex flex-col rounded-xl shadow border">

    <!-- HEADER -->
    <div class="bg-green-600 text-white px-4 py-3 flex items-center gap-3 rounded-t-xl">
        <h1 class="font-semibold">{{ $topic->judul }}</h1>
    </div>

    <!-- CHAT AREA -->
    <div id="chat-area" class="flex-1 overflow-y-auto p-4 space-y-4 bg-gray-50">
        <!-- balasan akan diload via AJAX -->
    </div>

    <!-- INPUT AREA -->
    @auth
    <div class="bg-white border-t px-4 py-3 flex items-center gap-2 rounded-b-xl">
        <input id="message-input" type="text" placeholder="Tulis pesan..." 
            class="flex-1 border rounded-full px-4 py-2 focus:outline-none">

        <button id="send-btn" 
            class="bg-green-600 text-white px-4 py-2 rounded-full hover:bg-green-700">➤</button>
    </div>
    @else
    <div class="bg-white border-t px-4 py-3 text-center text-gray-500 rounded-b-xl">
        🔒 Login untuk bisa mengirim pesan
    </div>
    @endauth
</div>

<script>
    const chatArea = document.getElementById('chat-area');
    const topicId = {{ $topic->id }};
    const repliesUrl = "{{ route('forum.replies', $topic->id) }}";
    const sendUrl = "{{ route('forum.reply', $topic->id) }}";

    // Load replies setiap 3 detik (polling)
    function loadReplies() {
        fetch(repliesUrl)
            .then(res => res.json())
            .then(data => {
                chatArea.innerHTML = '';
                data.forEach(r => {
                    chatArea.innerHTML += `
                    <div class="flex items-start gap-2">
                        <img src="${r.avatar}" class="w-8 h-8 rounded-full">
                        <div class="bg-white p-3 rounded-2xl shadow max-w-[70%]">
                            <p class="text-sm font-semibold text-green-600">${r.user}</p>
                            <p class="text-gray-800">${r.konten}</p>
                            <div class="text-xs text-gray-400 mt-1 text-right">${r.waktu}</div>
                        </div>
                    </div>`;
                });
                chatArea.scrollTop = chatArea.scrollHeight;
            });
    }

    loadReplies();
    setInterval(loadReplies, 3000);

    // Kirim pesan via AJAX
    document.getElementById('send-btn')?.addEventListener('click', () => {
        let message = document.getElementById('message-input').value;
        if(message.trim() === '') return;

        fetch(sendUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ konten: message })
        }).then(res => res.json())
          .then(() => {
            document.getElementById('message-input').value = '';
            loadReplies();
        });
    });
</script>
@endsection
