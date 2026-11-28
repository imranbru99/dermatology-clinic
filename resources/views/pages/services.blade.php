@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Clearhaven offers full-body skin checks, acne programs, lesion biopsies, cryotherapy, light-based therapy, and cosmetic consult add-ons across coastal San Diego.</p>
        <div class="grid-3">
            @foreach([
                ['full-skin-check','Full-Body Skin Check','https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?auto=format&fit=crop&w=1600&q=80'],
                ['acne-program','Acne Program','https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1600&q=80'],
                ['lesion-biopsy','Lesion Biopsy','https://images.unsplash.com/photo-1556228578-0d85b1a4d571?auto=format&fit=crop&w=1600&q=80'],
                ['cryotherapy','Cryotherapy','https://images.unsplash.com/photo-1515377905703-c4788e51af15?auto=format&fit=crop&w=1600&q=80'],
                ['light-therapy','Light-Based Therapy','https://images.unsplash.com/photo-1570172619604-71b83c1b5b8a?auto=format&fit=crop&w=1600&q=80'],
                ['cosmetic-consult','Cosmetic Consult','https://images.unsplash.com/photo-1631217868264-e5b90bb7e133?auto=format&fit=crop&w=1600&q=80'],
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
