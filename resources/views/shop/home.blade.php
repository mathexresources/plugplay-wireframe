@extends('layouts.app')
@section('step', '1')
@section('content')
<section class="pp-hero" id="vyber-auta">
  <div class="container py-5">
    <div class="row g-5 align-items-center py-lg-4">
      <div class="col-lg-6">
        <div class="pp-hero-badge mb-4"><i class="bi bi-mortarboard-fill"></i> <span><b>Tohle je školní projekt.</b> Vše funguje, ale nic se neprodává ani neplatí.</span></div>
        <h1 class="mb-4">Moderní výbava do&nbsp;staršího auta. <em>Zapojíš ji sám.</em></h1>
        <p class="lead mb-4">USB-C nabíjení, Bluetooth, parkovací senzory nebo automatická světla. Každý produkt jsme vyzkoušeli v konkrétním modelu a přidali k němu návod krok za krokem.</p>

        <div class="pp-picker p-4">
          <div class="d-flex align-items-center gap-2 mb-3"><span class="pp-picker-ic"><i class="bi bi-car-front-fill"></i></span><h2 class="h5 mb-0">Jaké máš auto?</h2></div>
          @auth
            @if (auth()->user()->cars->isNotEmpty())
              <div class="d-flex flex-wrap align-items-center gap-2 small mb-3">
                <span class="text-secondary">Z tvé garáže:</span>
                @foreach (auth()->user()->cars as $c)
                  <form method="post" action="{{ route('car.select') }}">@csrf <input type="hidden" name="car_id" value="{{ $c->id }}">
                    <button class="pp-chip {{ $c->is_active ? 'on' : '' }}">{{ $c->label }}</button></form>
                @endforeach
                <span class="text-secondary">nebo vyber jiné:</span>
              </div>
            @endif
          @endauth
          <form method="post" action="{{ route('car.select') }}" id="car-picker">@csrf
            <div class="row g-2">
              <div class="col-sm-4"><label class="form-label small mb-1 text-secondary" for="brand">Značka</label>
                <select class="form-select" id="brand" required><option value="">Vyber…</option></select></div>
              <div class="col-sm-4"><label class="form-label small mb-1 text-secondary" for="model">Model</label>
                <select class="form-select" id="model" name="car_model_id" required disabled><option value="">–</option></select></div>
              <div class="col-sm-4"><label class="form-label small mb-1 text-secondary" for="body">Karoserie</label>
                <select class="form-select" id="body" name="body_type" disabled><option value="">–</option></select></div>
            </div>
            <button class="btn btn-primary btn-lg w-100 mt-3">Ukázat, co jde vylepšit <i class="bi bi-arrow-right"></i></button>
          </form>
          <div class="d-flex flex-wrap justify-content-between gap-2 small mt-3">
            <a href="{{ route('contact', ['typ' => 'dotaz', 'predmet' => 'Nevím, jaký mám model']) }}" class="link-secondary">Nevíš si rady s modelem? Poradíme</a>
            <a href="{{ route('catalog') }}" class="link-secondary">Procházet celý katalog →</a>
          </div>
        </div>

        <div class="d-flex flex-wrap gap-4 mt-4 pp-hero-stats">
          <div><b>{{ $stats['products'] }}</b>produktů</div>
          <div><b>{{ $stats['models'] }}</b>ověřených modelů</div>
          <div><b>{{ $stats['guides'] }}</b>návodů s videem</div>
          <div class="ms-sm-auto small align-self-end">Demo: <code class="text-warning">petr@example.cz / heslo123</code><br>admin: <code class="text-warning">admin@plugplay.cz / admin123</code></div>
        </div>
      </div>

      <div class="col-lg-6 d-none d-sm-block">
        <div class="pp-stage">
          <div class="pp-stage-car">
            <div class="position-relative">
              <svg viewBox="0 0 800 300" fill="none" stroke="#cfe0ff" stroke-width="2.5" stroke-linejoin="round" role="img" aria-label="Schéma auta">
                <path d="M30 225 L35 110 Q40 75 80 72 L330 66 L400 66 Q430 66 455 85 L560 140 L740 160 Q775 168 775 195 L775 225 Z" fill="rgba(31,111,235,.12)"/>
                <path d="M60 135 L65 92 L200 88 L200 135 Z M215 88 L320 84 L320 135 L215 135 Z M335 84 L400 84 Q420 84 440 98 L500 135 L335 135 Z" fill="rgba(160,200,255,.18)" stroke-opacity=".7"/>
                <circle cx="155" cy="228" r="46" fill="#0d1220"/><circle cx="155" cy="228" r="18"/>
                <circle cx="625" cy="228" r="46" fill="#0d1220"/><circle cx="625" cy="228" r="18"/>
                <line x1="327" y1="140" x2="327" y2="220" stroke-opacity=".5"/>
                <line x1="20" y1="276" x2="790" y2="276" stroke-opacity=".25" stroke-dasharray="2 8"/>
              </svg>
              <a href="{{ route('catalog', 'nabijeni-a-usb') }}" class="pp-hot" style="left:44%;top:30%"><span class="dot"><i class="bi bi-usb-c"></i></span><span class="label">USB-C místo zapalovače</span></a>
              <a href="{{ route('catalog', 'radio-bluetooth-a-zvuk') }}" class="pp-hot" style="left:58%;top:57%"><span class="dot"><i class="bi bi-bluetooth"></i></span><span class="label">Bluetooth v originálním rádiu</span></a>
              <a href="{{ route('catalog', 'osvetleni') }}" class="pp-hot" style="left:84%;top:80%"><span class="dot"><i class="bi bi-lightbulb"></i></span><span class="label">LED bez chybových hlášek</span></a>
              <a href="{{ route('catalog', 'parkovaci-senzory-a-kamery') }}" class="pp-hot" style="left:14%;top:80%"><span class="dot"><i class="bi bi-p-square"></i></span><span class="label">Parkovací senzory</span></a>
            </div>
          </div>
          @php $floats = [['left:4%;top:2%', -4], ['left:38%;top:0', 2], ['right:2%;top:6%', -2]]; @endphp
          @foreach ($photos->take(3) as $i => $p)
            <a href="{{ route('product.show', $p->slug) }}" class="pp-float d-none d-sm-block" style="{{ $floats[$i][0] }};transform:rotate({{ $floats[$i][1] }}deg)">
              <div class="pp-img"><img src="{{ $p->image_url }}" alt="{{ $p->name }}" loading="lazy"></div>
              <div class="cap"><span>{{ czk($p->price) }}</span>{{ \Illuminate\Support\Str::limit($p->name, 38) }}</div>
            </a>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>

<section class="container py-5">
  <div class="d-flex justify-content-between align-items-end mb-4">
    <div><div class="pp-eyebrow mb-1">Ověřeno v autě</div><h2 class="mb-0">Nejčastější modely našich zákazníků</h2></div>
    <a href="{{ route('catalog') }}" class="small d-none d-sm-inline">Jiné auto? Univerzální produkty →</a>
  </div>
  <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-3">
    @foreach ($popular as $m)
      <div class="col"><a href="{{ route('car.show', $m->slug) }}" class="pp-model">
        <div class="pp-img">@if ($m->image_url)<img src="{{ $m->image_url }}" alt="{{ $m->full_name }}" loading="lazy">@else
          <svg viewBox="0 0 800 300" fill="none" stroke="#1f6feb" stroke-width="10" stroke-linejoin="round" aria-hidden="true"><path d="M30 225 L35 110 Q40 75 80 72 L330 66 L400 66 Q430 66 455 85 L560 140 L740 160 Q775 168 775 195 L775 225 Z" fill="#fff"/><circle cx="155" cy="228" r="46" fill="#fff"/><circle cx="625" cy="228" r="46" fill="#fff"/></svg>@endif</div>
        <div class="p-3"><b>{{ $m->full_name }}</b><div class="small text-secondary">{{ $m->years }} · {{ $m->upgrade_count }} {{ plural($m->upgrade_count, 'upgrade', 'upgrady', 'upgradů') }}</div></div>
      </a></div>
    @endforeach
  </div>
</section>

<section class="container pb-5">
  <div class="text-center mb-4"><div class="pp-eyebrow mb-1">Jak to funguje</div><h2>Od výběru auta po hotovou montáž</h2></div>
  <div class="row g-3">
    @foreach ([
      ['bi-car-front', 'Zadáš svoje auto', 'Ukážeme jen produkty, které do něj opravdu pasují.'],
      ['bi-grid-3x3-gap', 'Vybereš, co vylepšit', 'Klikneš na část auta – interiér, světla, zamykání nebo kufr.'],
      ['bi-patch-check', 'Víš, do čeho jdeš', 'Ještě před nákupem vidíš náročnost, čas montáže, nářadí a výsledek našeho testu.'],
      ['bi-tools', 'Zapojíš to sám', 'Podle návodu s ilustracemi a videem pro tvůj model. Kabeláž s konektorem je v balení.'],
    ] as $i => [$icon, $t, $d])
      <div class="col-sm-6 col-lg-3"><div class="pp-step-card"><div class="n"><i class="bi {{ $icon }}"></i></div>
        <div class="small fw-bold text-secondary mb-1">Krok {{ $i + 1 }}</div><h3 class="h5">{{ $t }}</h3><p class="small text-secondary mb-0">{{ $d }}</p></div></div>
    @endforeach
  </div>
</section>

<section class="container pb-5">
  <div class="d-flex justify-content-between align-items-end mb-4">
    <div><div class="pp-eyebrow mb-1">Proměny</div><h2 class="mb-0">Před a po montáži</h2></div>
    <a href="{{ route('showcases') }}" class="small">Další proměny →</a>
  </div>
  <div class="row g-4">
    @forelse ($showcases as $s)
      <div class="col-md-4"><div class="pp-product">
        <div class="pp-ba"><div class="pp-img"><img src="{{ $s->url($s->before_image) }}" alt="Před" loading="lazy"></div><div class="pp-img"><img src="{{ $s->url($s->after_image) }}" alt="Po" loading="lazy"></div>
          <span class="lbl text-bg-dark">PŘED</span><span class="lbl text-bg-primary" style="left:calc(50% + .6rem)">PO</span></div>
        <div class="p-3"><b>{{ $s->title }}</b><div class="small text-secondary">{{ $s->author_name }}@if ($s->product) · <a href="{{ route('product.show', $s->product->slug) }}">{{ $s->product->name }}</a>@endif</div></div>
      </div></div>
    @empty
      @foreach ($featured as $p)
        @php
          $carM = $p->carModels->first(fn ($m) => $m->image_url) ?? $p->carModels->first();
          $after = $p->image_url ?? $p->images->first()?->url;
        @endphp
        <div class="col-md-4"><a href="{{ route('product.show', $p->slug) }}" class="pp-product text-reset text-decoration-none">
          <div class="pp-ba">
            <div class="pp-img">@if ($carM?->image_url)<img src="{{ $carM->image_url }}" alt="{{ $carM->full_name }}" loading="lazy">@else<i class="bi bi-car-front"></i>@endif</div>
            <div class="pp-img">@if ($after)<img src="{{ $after }}" alt="{{ $p->name }}" loading="lazy">@else<i class="bi {{ $p->category->icon ?? 'bi-stars' }}"></i>@endif</div>
            <span class="lbl text-bg-dark">{{ $carM ? \Illuminate\Support\Str::upper($carM->short_name ?? $carM->name) : 'PŘED' }}</span><span class="lbl text-bg-primary" style="left:calc(50% + .6rem)">+ UPGRADE</span>
          </div>
          <div class="p-3"><b>{{ $p->name }}</b><div class="small text-secondary">{{ $p->install_time }} · @include('partials.diff', ['d' => $p->difficulty]) {{ \App\Models\Product::DIFFICULTY[$p->difficulty] }}</div></div>
        </a></div>
      @endforeach
    @endforelse
  </div>
</section>

<section class="container pb-5">
  <div class="pp-trust p-4 p-lg-5">
    <div class="row g-5 align-items-center">
      <div class="col-lg-5">
        <div class="pp-collage">
          @for ($i = 0; $i < 4; $i++)
            @php $cp = $photos->get($i + 3) ?? $photos->get($i); @endphp
            <div class="pp-img">@if ($cp)<img src="{{ $cp->image_url }}" alt="{{ $cp->name }}" loading="lazy">@else<i class="bi {{ ['bi-usb-c', 'bi-bluetooth', 'bi-lightbulb', 'bi-p-square'][$i] }}"></i>@endif</div>
          @endfor
        </div>
      </div>
      <div class="col-lg-7">
        <div class="pp-eyebrow mb-2" style="color:#8fb8ff">Proč PlugPlay</div>
        <h2 class="h1 mb-3">Prodáváme jen to, co jsme sami zapojili</h2>
        <p class="mb-4" style="color:#b8c3d6">Každý produkt nejdřív vyzkoušíme v reálném autě. V recenzi najdeš výhody i slabiny – nic nepřikrášlujeme.</p>
        <div class="row g-4">
          <div class="col-sm-6 pp-feat"><i class="bi bi-check2-circle"></i><div><b class="text-white">Ověřená kompatibilita</b><div class="small">Víš přesně, do kterých modelů produkt pasuje.</div></div></div>
          <div class="col-sm-6 pp-feat"><i class="bi bi-camera-video"></i><div><b class="text-white">Návody a videa</b><div class="small">Krok za krokem, s ilustracemi a videem.</div></div></div>
          <div class="col-sm-6 pp-feat"><i class="bi bi-cpu"></i><div><b class="text-white">Vlastní vývoj</b><div class="small">Část elektroniky navrhujeme a skládáme sami.</div></div></div>
          <div class="col-sm-6 pp-feat"><i class="bi bi-box-seam"></i><div><b class="text-white">Zásilkovna od 69 Kč</b><div class="small">Odesíláme do druhého dne, vrácení do 30 dnů.</div></div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="container pb-4">
  <h2 class="h5">Autoelektronika do starších aut bez návštěvy servisu</h2>
  <p class="small text-secondary mb-0">Starší auto nemusí znamenat zastaralou výbavu. Nabízíme USB-C nabíječky místo zapalovače, Bluetooth adaptéry do originálních rádií, LED osvětlení, parkovací senzory i moduly pro komfortní zamykání. U každého produktu uvádíme, se kterými modely jsme ho ověřili, jak náročná je montáž a jaké nářadí budeš potřebovat.</p>
</section>
@endsection

@push('scripts')
<script>
  const CARS = @json($carsJson);
  const brand = document.getElementById('brand'), model = document.getElementById('model'), body = document.getElementById('body');
  Object.keys(CARS).forEach(b => brand.add(new Option(b, b)));
  const fill = (sel, items, empty) => { sel.innerHTML = ''; sel.add(new Option(empty, '')); items.forEach(([v, l]) => sel.add(new Option(l, v))); sel.disabled = !items.length; };
  brand.addEventListener('change', () => {
    fill(model, (CARS[brand.value] || []).map(m => [m.id, `${m.label} ${m.years}`]), 'Vyber model…');
    fill(body, [], '–');
    if (model.options.length === 2) { model.selectedIndex = 1; model.dispatchEvent(new Event('change')); }
  });
  model.addEventListener('change', () => {
    const m = (CARS[brand.value] || []).find(x => String(x.id) === model.value);
    fill(body, (m ? m.bodies : []).map(b => [b, b]), 'Nevím / nezáleží');
  });
</script>
@endpush
