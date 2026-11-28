@extends('layouts.app')

@section('title', 'Joyrig Game Trucks')
@section('meta_description', 'Climate-controlled game trailers with console kits and honest travel ETAs — DFW parties book mobile gaming that arrives staged, not scrambling for HDMI.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Joyrig<br>Game Trucks</h1>
        <p>Climate-controlled game trailers with console kits and honest travel ETAs — DFW parties book mobile gaming that arrives staged, not scrambling for HDMI.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a game truck</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Compare truck packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Joyrig rents birthday game trucks, corporate team-play trailers, school carnival blocks, twin-trailer events, and overnight hold packages across the DFW Metroplex.</p>
        <div class="grid-3">
            @foreach([
                ['birthday-truck','Birthday Trucks','Climate-controlled multiplayer trailers.','https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?auto=format&fit=crop&w=1600&q=80'],
                ['twin-trailer','Twin Trailers','Two trucks for big guest lists.','https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-team','Corporate Team Play','Office and outdoor team blocks.','https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why DFW hosts choose Joyrig</h2>
        <p class="lede">Game trucks disappoint when parking, power, and game lists are afterthoughts. We lock the route sheet first.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Route-sheet honesty</h3>
                <p>Travel windows and parking notes print before wheels roll.</p>
            </div>
            <div class="panel">
                <h3>Console kit IDs</h3>
                <p>Every trailer leaves with tagged controllers and game packs.</p>
            </div>
            <div class="panel">
                <h3>ERP-run fleet</h3>
                <p>Trucks, deposits, and overtime live in one admin.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Joyrig ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>19</strong> Weekend holds</div>
                    <div class="metric"><strong>$142k</strong> Pipeline</div>
                    <div class="metric"><strong>6</strong> Trucks ready</div>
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
