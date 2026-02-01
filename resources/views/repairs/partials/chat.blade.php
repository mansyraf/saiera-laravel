@extends('layouts.template')

@section('content')
<div class="container">

    <h3>Repair Assistant (SAIERA)</h3>

    <div id="chat-box" class="border p-3 mb-3" style="height:400px; overflow-y:auto;">
        @foreach ($repair->messages as $msg)
            <div>
                <strong>{{ $msg->role === 'user' ? 'You' : 'SAIERA' }}:</strong>
                {{ $msg->content }}
            </div>
        @endforeach
    </div>

    <form id="chat-form">
        @csrf
        <input type="text" id="message" class="form-control" placeholder="Describe your laptop issue..." required>
        <button class="btn btn-primary mt-2">Send</button>
    </form>

</div>
@endsection

@section('scripts')
<script>
const form = document.getElementById('chat-form');
const chatBox = document.getElementById('chat-box');

form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const input = document.getElementById('message');
    const message = input.value;

    chatBox.innerHTML += `<div><b>You:</b> ${message}</div>`;
    input.value = '';

    const res = await fetch("{{ route('repairs.chat', $repair->id) }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ message })
    });

    const data = await res.json();

    chatBox.innerHTML += `<div><b>SAIERA:</b> ${data.reply}</div>`;
    chatBox.scrollTop = chatBox.scrollHeight;
});
</script>
@endsection
