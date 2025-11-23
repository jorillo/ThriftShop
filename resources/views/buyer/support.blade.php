@extends('layouts.buyer')

@section('title', 'Support | ThriftShop')

@section('content')
<div class="wrap page text-center">
    <h1>How can we help?</h1>
    <p class="text-muted mb-4">Search our help center or contact us below.</p>

    <div class="card centered">
        <h2>Contact Support</h2>
        <form>
            <div class="form-group">
                <label class="text-left label">Subject</label>
                <input type="text" class="input" placeholder="Order Issue...">
            </div>
            <div class="form-group">
                <label class="text-left label">Message</label>
                <textarea class="input" rows="5" placeholder="Describe your issue..."></textarea>
            </div>
            <button class="btn btn-primary w-full">Send Message</button>
        </form>
    </div>

    <div class="mt-30">
        <a href="{{ route('buyer.faq') }}" class="btn btn-outline">View FAQs</a>
    </div>
</div>
@endsection