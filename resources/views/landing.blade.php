@extends('scuttle::layout')

@section('title', $p['title'][0])
@section('crumb', $p['crumb'][0])
@section('description', $p['description'][0])
@section('canonical', 'https://scuttle.dev/'.$slug)

@section('content')
<article class="wrap page">
  <span class="lbl dot" data-i="ld_l">{{ $p['crumb'][0] }}</span>
  <h1 data-i="ld_h">{{ $p['h'][0] }}</h1>
  <p class="lead" data-i="ld_lead">{{ $p['lead'][0] }}</p>
  <div class="cta" style="display:flex;gap:10px;flex-wrap:wrap;margin-top:22px">
    <a class="btn" href="{{ config('scuttle-dev.booking_url') }}" data-i="ld_b1" data-sda-event="Contact button click">Book a call</a>
    <a class="btn o" href="{{ route('scuttle.pricing') }}" data-i="ld_b2">See the prices</a>
  </div>

  {{-- The sentences come from Landing.php, never from input, so the links and bold in them are printed as they are. --}}
  @foreach($p['blocks'] as $i => $b)
  <h2 data-i="ld_s{{ $i }}">{{ $b['h'][0] }}</h2>
  @if($b['ordered'])<ol>@else<ul>@endif

    @foreach($b['items'] as $j => $item)
    <li data-i="ld_s{{ $i }}_{{ $j }}">{!! $item[0] !!}</li>
    @endforeach
  @if($b['ordered'])</ol>@else</ul>@endif

  @endforeach

  <h2 data-i="ld_c_h">{{ $p['cta']['h'][0] }}</h2>
  <p data-i="ld_c_p">{{ $p['cta']['p'][0] }}</p>
  <p><a class="btn" href="{{ config('scuttle-dev.booking_url') }}" data-i="ld_c_b" data-sda-event="Contact button click">Book a call</a></p>
</article>
@endsection

@push('nl')
<script>
Object.assign(window.SCUTTLE_NL.t, @json($nl));
</script>
@endpush
