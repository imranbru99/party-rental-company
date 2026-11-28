@extends('layouts.app')

@section('title', 'Festkit Rentals')
@section('meta_description', 'Dallas party rentals for tents, tables, and lounge sets — inventory counts and delivery windows tracked so planners see gear lists, not mystery vans.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Festkit<br>Rentals</h1>
        <p>Dallas party rentals for tents, tables, and lounge sets — inventory counts and delivery windows tracked so planners see gear lists, not mystery vans.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a rental quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse rental packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Festkit Rentals provides tent packages, table and chair sets, lounge furniture, linen collections, outdoor heating/cooling, and full delivery-setup crews across North Texas.</p>
        <div class="grid-3">
            @foreach([
                ['tent-package','Tent Package','Frame tents sized to guest count.','https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1600&q=80'],
                ['tables-chairs','Tables & Chairs','Counted stacks before load-out.','https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&w=1600&q=80'],
                ['lounge-furniture','Lounge Furniture','VIP and cocktail zones ready.','https://images.unsplash.com/photo-1478144592103-25e218a04889?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why North Texas books Festkit</h2>
        <p class="lede">Warehouse crews who publish item counts and delivery windows before trucks leave — with every deposit on one event card.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Kit-level inventory</h3>
                <p>Every table, chair, and linen is scanned against the order before load-out.</p>
            </div>
            <div class="panel">
                <h3>Delivery windows</h3>
                <p>Venue access times live on the job so crews arrive ready.</p>
            </div>
            <div class="panel">
                <h3>ERP-run rentals</h3>
                <p>Quotes, deposits, and returns sit next to the gear list.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Festkit ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>34</strong> Active rentals</div>
                    <div class="metric"><strong>$188k</strong> Pipeline</div>
                    <div class="metric"><strong>520</strong> Chairs ready</div>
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
