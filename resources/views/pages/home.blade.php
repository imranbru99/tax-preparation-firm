@extends('layouts.app')

@section('title', 'Fileroot Tax')
@section('meta_description', 'Phoenix tax preparers who keep W-2s, 1099s, and LLC returns organized — document checklists, e-file status, and estimate reviews on one client record.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Fileroot<br>Tax</h1>
        <p>Phoenix tax preparers who keep W-2s, 1099s, and LLC returns organized — document checklists, e-file status, and estimate reviews on one client record.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a tax intake</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View tax services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Fileroot prepares individual returns, LLC/S-corp filings, quarterly estimates, amended returns, prior-year catch-up, and IRS notice response across the East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['individual-return','Individual Return','Checklist intakes and e-file status.','https://images.unsplash.com/photo-1586486855514-8c633cc6fd38?auto=format&fit=crop&w=1600&q=80'],
                ['llc-scorp-return','LLC / S-Corp Return','Entity filings with K-1 coordination.','https://images.unsplash.com/photo-1554224311-beee4ece2c0e?auto=format&fit=crop&w=1600&q=80'],
                ['quarterly-estimates','Quarterly Estimates','Vouchers when income shifts.','https://images.unsplash.com/photo-1556745757-8d76bdb6984b?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Phoenix files with Fileroot</h2>
        <p class="lede">Preparers who treat document checklists, e-file acknowledgments, and quarterly estimates as tracked work — not April chaos.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Document checklists</h3>
                <p>Clients see what is missing before the appointment ends.</p>
            </div>
            <div class="panel">
                <h3>Estimate reviews</h3>
                <p>Quarterly vouchers adjusted when income shifts mid-year.</p>
            </div>
            <div class="panel">
                <h3>ERP-run filings</h3>
                <p>Returns, appointments, and invoices share one Filament board.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Fileroot ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>210</strong> Open returns</div>
                    <div class="metric"><strong>$142k</strong> Pipeline</div>
                    <div class="metric"><strong>34</strong> Docs due</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
