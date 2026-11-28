@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Festkit Rentals provides tent packages, table and chair sets, lounge furniture, linen collections, outdoor heating/cooling, and full delivery-setup crews across North Texas.</p>
        <div class="grid-3">
            @foreach([
                ['tent-package','Tent Package','https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1600&q=80'],
                ['tables-chairs','Tables & Chairs','https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=1600&q=80'],
                ['lounge-furniture','Lounge Furniture','https://images.unsplash.com/photo-1478144592103-25e218a04889?auto=format&fit=crop&w=1600&q=80'],
                ['linen-collection','Linen Collection','https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1600&q=80'],
                ['outdoor-climate','Outdoor Climate','https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1600&q=80'],
                ['delivery-setup','Delivery & Setup','https://images.unsplash.com/photo-1505236858219-8359eb29e329?auto=format&fit=crop&w=1600&q=80'],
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
