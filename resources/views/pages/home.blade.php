@extends('layouts.app')

@section('title', 'Brickyield Capital')
@section('meta_description', 'Atlanta real estate investment with underwriting memos, acquisition pipelines, and capex tickets — so hold decisions sit on data, not hallway consensus.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Brickyield<br>Capital</h1>
        <p>Atlanta real estate investment with underwriting memos, acquisition pipelines, and capex tickets — so hold decisions sit on data, not hallway consensus.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Submit a deal for review</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See investment services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Brickyield offers deal sourcing intake, underwriting packages, acquisition closing support, value-add capex management, asset hold reviews, and disposition prep across metro Atlanta.</p>
        <div class="grid-3">
            @foreach([
                ['underwriting-package','Underwriting Package','Assumptions versioned for IC review.','https://images.unsplash.com/photo-1560520653-9e0e4c89eb11?auto=format&fit=crop&w=1600&q=80'],
                ['value-add-capex','Value-Add Capex','Budgets and vendor closeouts.','https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80'],
                ['asset-hold-review','Hold Reviews','Quarterly hold/exit notes.','https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Atlanta partners with Brickyield</h2>
        <p class="lede">Investors who underwrite with written memos, track capex like projects, and calendar hold/exit reviews.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Underwriting memos</h3>
                <p>Assumptions live on the deal record — not a private spreadsheet.</p>
            </div>
            <div class="panel">
                <h3>Capex as tickets</h3>
                <p>Renovations assign budgets, vendors, and closeout notes.</p>
            </div>
            <div class="panel">
                <h3>Hold calendars</h3>
                <p>Quarterly reviews surface so exits are intentional.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Brickyield ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>11</strong> Active deals</div>
                    <div class="metric"><strong>$6.2M</strong> AUM pipeline</div>
                    <div class="metric"><strong>7</strong> Capex open</div>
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
