@extends('layouts.app')

@section('title', 'Secondstitch Consignment')
@section('meta_description', 'Seattle consignment with clear intake rules, payout tracking, and curated racks — so consignors and shoppers both know what the floor stands for.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Secondstitch<br>Consignment</h1>
        <p>Seattle consignment with clear intake rules, payout tracking, and curated racks — so consignors and shoppers both know what the floor stands for.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an intake</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse store services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Secondstitch handles consignment intake appointments, curated thrift shopping, seasonal rack resets, donor drop-offs, reseller pulls, and payout statements for Seattle consignors and shoppers.</p>
        <div class="grid-3">
            @foreach([
                ['consignment-intake','Consignment Intake','Guidelines first, tags second.','https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1600&q=80'],
                ['curated-floor-pull','Curated Floor Pull','Size and vibe notes saved.','https://images.unsplash.com/photo-1555529669-e69e7aa0ba9a?auto=format&fit=crop&w=1600&q=80'],
                ['payout-statement','Payout Statement','Sold tags and splits on record.','https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Seattle consigns with Secondstitch</h2>
        <p class="lede">Floor teams who treat curation, splits, and turn rates as craft — tracked from intake to payout.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Clear intake</h3>
                <p>Acceptance guidelines are written, not whispered at the door.</p>
            </div>
            <div class="panel">
                <h3>Payout memory</h3>
                <p>Sold items and splits stay on the consignor record.</p>
            </div>
            <div class="panel">
                <h3>ERP-run floor</h3>
                <p>Tags, appointments, and invoices live in Filament for the desk.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Secondstitch ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>64</strong> Open intakes</div>
                    <div class="metric"><strong>$52k</strong> Month retail</div>
                    <div class="metric"><strong>2.1k</strong> Floor SKUs</div>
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
