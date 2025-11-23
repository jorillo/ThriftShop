@extends('layouts.buyer')

@section('title', 'FAQ | ThriftShop')

@section('content')
<div class="wrap page text-page">
    <h1>Frequently Asked Questions</h1>

    <div class="faq-item open">
        <div class="faq-question">How do I track my order?</div>
        <div class="faq-answer">
            You can track your order by going to your profile settings and clicking on "Order History", or by clicking the tracking link sent to your email.
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question">What is the return policy?</div>
        <div class="faq-answer">
            We accept returns within 7 days of delivery if the item is not as described. Please record an unboxing video as proof.
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question">Can I cancel my order?</div>
        <div class="faq-answer">
            Orders can be cancelled while the status is still "Pending". Once shipped, cancellations are not allowed.
        </div>
    </div>
    
    <div class="mt-30">
        <a href="{{ route('buyer.support') }}">Back to Support</a>
    </div>
</div>
@endsection