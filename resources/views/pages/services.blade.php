@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Combwright provides hive installation, seasonal management, swarm capture, pollination placement, queen replacement, and equipment mentoring across Western North Carolina.</p>
        <div class="grid-3">
            @foreach([
                ['hive-installation','Hive Installation','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['seasonal-management','Seasonal Management','https://images.unsplash.com/photo-1587049352846-4a7b5795f71a?auto=format&fit=crop&w=1600&q=80'],
                ['swarm-capture','Swarm Capture','https://images.unsplash.com/photo-1563974318767-a4de8559bc47?auto=format&fit=crop&w=1600&q=80'],
                ['pollination-placement','Pollination Placement','https://images.unsplash.com/photo-1464226184886-96c4f9d4b2f7?auto=format&fit=crop&w=1600&q=80'],
                ['queen-replacement','Queen Replacement','https://images.unsplash.com/photo-1507427100689-2bf8574e32d4?auto=format&fit=crop&w=1600&q=80'],
                ['equipment-mentoring','Equipment Mentoring','https://images.unsplash.com/photo-1471943311425-4f7a4e8b8c2c?auto=format&fit=crop&w=1600&q=80'],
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
