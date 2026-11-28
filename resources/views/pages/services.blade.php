@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Secondstitch handles consignment intake appointments, curated thrift shopping, seasonal rack resets, donor drop-offs, reseller pulls, and payout statements for Seattle consignors and shoppers.</p>
        <div class="grid-3">
            @foreach([
                ['consignment-intake','Consignment Intake','https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1600&q=80'],
                ['curated-floor-pull','Curated Floor Pull','https://images.unsplash.com/photo-1555529669-e69e7aa0ba9a?auto=format&fit=crop&w=1600&q=80'],
                ['seasonal-rack-reset','Seasonal Rack Reset','https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=1600&q=80'],
                ['donor-drop-off','Donor Drop-Off','https://images.unsplash.com/photo-1469334031218-e382a71b716b?auto=format&fit=crop&w=1600&q=80'],
                ['reseller-pull','Reseller Pull','https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=1600&q=80'],
                ['payout-statement','Payout Statement','https://images.unsplash.com/photo-1472851294608-062f824d29cc?auto=format&fit=crop&w=1600&q=80'],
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
