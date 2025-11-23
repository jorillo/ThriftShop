@extends('layouts.seller')

@section('title', 'Messages | Seller')

@section('content')
<h1 class="page-title mb-4">Messages</h1>
<div class="chat-layout">
    <div class="chat-list">
        <div class="chat-item active">
            <div class="font-bold font-14">John Doe</div>
            <div class="text-xs text-muted">Is this available?</div>
        </div>
        <div class="chat-item">
            <div class="font-bold font-14">Maria C.</div>
            <div class="text-xs text-muted">Thanks!</div>
        </div>
    </div>
    <div class="chat-main">
        <div class="chat-msgs">
            <div class="msg msg-in">Hi, is the graphic tee still available?</div>
            <div class="msg msg-out">Yes, it is! Ready to ship.</div>
        </div>
        <div class="chat-input-area">
            <input type="text" class="input chat-input-field" placeholder="Type a message...">
            <button class="btn-primary btn-send-msg"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>
</div>
@endsection