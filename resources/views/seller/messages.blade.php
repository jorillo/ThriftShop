@extends('layouts.seller')

@section('title', 'Messages')

@section('content')
<div class="header">
    <h1 class="page-title">Messages</h1>
</div>

<div class="chat-layout">
    <!-- Sidebar: List of Conversations -->
    <div class="chat-sidebar">
        @forelse($conversations as $user)
            <a href="{{ route('seller.messages', ['user_id' => $user->id]) }}" 
               class="chat-item {{ (isset($activeChat) && $activeChat->id == $user->id) ? 'active' : '' }}">
                <div class="avatar" style="margin-right:10px;">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <div>
                    <div style="font-weight:700; font-size:14px;">{{ $user->name }}</div>
                    <div style="font-size:12px; color:#666;">Click to view chat</div>
                </div>
            </a>
        @empty
            <div style="padding:20px; text-align:center; color:#999; font-size:13px;">
                No messages yet.
            </div>
        @endforelse
    </div>

    <!-- Main Chat Area -->
    <div class="chat-main">
        @if($activeChat)
            <!-- Chat Header -->
            <div style="padding:15px; border-bottom:1px solid #e2e8f0; font-weight:700;">
                {{ $activeChat->name }} <span class="badge info">{{ ucfirst($activeChat->role) }}</span>
            </div>

            <!-- Messages List -->
            <div class="chat-msgs" id="chatContainer">
                @foreach($messages as $msg)
                    <div class="msg {{ $msg->sender_id == Auth::id() ? 'msg-out' : 'msg-in' }}">
                        {{ $msg->message }}
                    </div>
                @endforeach
            </div>

            <!-- Input Area -->
            <form action="{{ route('seller.messages.store') }}" method="POST" class="chat-input-area">
                @csrf
                <input type="hidden" name="receiver_id" value="{{ $activeChat->id }}">
                <input type="text" name="message" class="input" placeholder="Type a message..." required autocomplete="off" style="margin-bottom:0;">
                <button type="submit" class="btn-primary" style="padding:10px 15px;">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        @else
            <!-- Empty State -->
            <div style="flex:1; display:flex; flex-direction:column; align-items:center; justify-content:center; color:#94a3b8;">
                <i class="fas fa-comments" style="font-size:40px; margin-bottom:10px;"></i>
                <p>Select a conversation to start chatting.</p>
            </div>
        @endif
    </div>
</div>

<script>
    // Auto-scroll to bottom of chat
    const container = document.getElementById('chatContainer');
    if(container) container.scrollTop = container.scrollHeight;
</script>
@endsection