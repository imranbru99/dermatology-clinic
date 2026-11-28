@extends('layouts.app')

@section('title', 'Clearhaven Dermatology')
@section('meta_description', 'Medical and procedural dermatology for San Diego — skin checks, acne plans, and biopsies with photo-tracked progress and ERP-backed procedure days.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Clearhaven<br>Dermatology</h1>
        <p>Medical and procedural dermatology for San Diego — skin checks, acne plans, and biopsies with photo-tracked progress and ERP-backed procedure days.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a skin consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse clinic services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clearhaven offers full-body skin checks, acne programs, lesion biopsies, cryotherapy, light-based therapy, and cosmetic consult add-ons across coastal San Diego.</p>
        <div class="grid-3">
            @foreach([
                ['full-skin-check','Full Skin Check','Photo-tracked lesion mapping.','https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=1600&q=80'],
                ['acne-program','Acne Program','Regimens with refill visibility.','https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80'],
                ['lesion-biopsy','Lesion Biopsy','Pathology callbacks on the chart.','https://images.unsplash.com/photo-1556228578-0d85b1a4d571?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why coastal patients choose Clearhaven</h2>
        <p class="lede">Dermatology staff who treat lesion photos, biopsy results, and refill timing as one chart — not scattered portals.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Photo-tracked plans</h3>
                <p>Lesion and acne progress photos live on the visit record.</p>
            </div>
            <div class="panel">
                <h3>Procedure-day readiness</h3>
                <p>Cryo, biopsy, and light kits inventoried before the block.</p>
            </div>
            <div class="panel">
                <h3>ERP-run follow-ups</h3>
                <p>Pathology callbacks and refill checks stay visible to staff.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Clearhaven ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>210</strong> Active charts</div>
                    <div class="metric"><strong>$118k</strong> Pipeline</div>
                    <div class="metric"><strong>33</strong> Proc slots</div>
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
