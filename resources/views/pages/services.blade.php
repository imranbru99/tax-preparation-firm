@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Fileroot prepares individual returns, LLC/S-corp filings, quarterly estimates, amended returns, prior-year catch-up, and IRS notice response across the East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['individual-return','Individual Return','https://images.unsplash.com/photo-1586486855514-8c633cc6fd38?auto=format&fit=crop&w=1600&q=80'],
                ['llc-scorp-return','LLC / S-Corp Return','https://images.unsplash.com/photo-1554224311-beee4ece2c0e?auto=format&fit=crop&w=1600&q=80'],
                ['quarterly-estimates','Quarterly Estimates','https://images.unsplash.com/photo-1556745757-8d76bdb6984b?auto=format&fit=crop&w=1600&q=80'],
                ['amended-return','Amended Return','https://images.unsplash.com/photo-1563986768494-4dee2763ff36?auto=format&fit=crop&w=1600&q=80'],
                ['prior-year-catchup','Prior-Year Catch-Up','https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1600&q=80'],
                ['irs-notice-response','IRS Notice Response','https://images.unsplash.com/photo-1554224154-26032ffc0d07?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
