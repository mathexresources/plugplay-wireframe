@extends('admin.layout')
@section('title', 'Sklad a expedice')
@section('content')
<h1 class="h3 mb-1">Sklad a expedice</h1>
<p class="text-secondary small mb-4">Funguje s běžnou USB nebo Bluetooth čtečkou čárových kódů – čtečka se chová jako klávesnice, takže stačí kliknout do pole a pípnout.</p>

<div class="row g-4">
  <div class="col-lg-7">
    <form method="post" action="{{ route('admin.warehouse.scan') }}" class="pp-card p-4 mb-4">@csrf
      <label class="form-label fw-bold" for="scan"><i class="bi bi-upc-scan"></i> Naskenuj kód</label>
      <div class="input-group input-group-lg">
        <input id="scan" name="code" class="form-control font-monospace @error('code') is-invalid @enderror" autofocus autocomplete="off" placeholder="číslo objednávky, SKU nebo EAN">
        <button class="btn btn-dark">Najít</button>
      </div>
      @error('code')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
      <div class="small text-secondary mt-2">
        <b>Štítek balíku</b> (číslo objednávky) → otevře objednávku a přepne ji na „Balíme“.
        <b>Produkt</b> (SKU / EAN) → příjem zboží od dodavatele.
      </div>
    </form>

    @if ($product)
      <form method="post" action="{{ route('admin.warehouse.receive') }}" class="pp-card p-4 mb-4 border-primary">@csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <div class="d-flex gap-3 align-items-center mb-3">
          <div class="pp-img sm flex-shrink-0" style="width:72px;height:72px;min-height:0">@if ($product->image_url)<img src="{{ $product->image_url }}" alt="">@else<i class="bi bi-box"></i>@endif</div>
          <div><h2 class="h5 mb-0">{{ $product->name }}</h2><div class="small text-secondary">{{ $product->sku }}{{ $product->ean ? ' · EAN '.$product->ean : '' }} · skladem <b>{{ $product->stock }} ks</b></div></div>
        </div>
        <div class="row g-2">
          <div class="col-sm-3"><label class="form-label small" for="q">Počet kusů</label><input id="q" type="number" name="quantity" value="1" class="form-control" required></div>
          <div class="col-sm-5"><label class="form-label small" for="sup">Dodavatel</label><input id="sup" name="supplier" class="form-control" list="suppliers" placeholder="např. Baseus CZ"></div>
          <div class="col-sm-4"><label class="form-label small" for="doc">Dodací list</label><input id="doc" name="document" class="form-control" placeholder="DL-…"></div>
        </div>
        <datalist id="suppliers">@foreach ($suppliers as $s)<option value="{{ $s }}">@endforeach</datalist>
        <div class="d-flex gap-2 mt-3"><button class="btn btn-primary"><i class="bi bi-box-arrow-in-down"></i> Naskladnit</button>
          <a href="{{ route('admin.warehouse') }}" class="btn btn-outline-dark">Zrušit</a>
          <span class="small text-secondary align-self-center ms-auto">Záporný počet = odpis (poškozené, reklamace).</span></div>
      </form>
    @endif

    <div class="pp-card p-3">
      <h2 class="h6 mb-2">Poslední příjmy a odpisy</h2>
      <table class="table table-sm small mb-0">
        <thead><tr><th>Kdy</th><th>Produkt</th><th class="text-end">Ks</th><th>Dodavatel</th><th>Doklad</th></tr></thead>
        <tbody>
          @forelse ($receipts as $r)
            <tr><td>{{ $r->created_at->format('j. n. H:i') }}</td><td>{{ $r->product?->name }}</td><td class="text-end {{ $r->quantity < 0 ? 'text-danger' : 'text-success' }}">{{ $r->quantity > 0 ? '+' : '' }}{{ $r->quantity }}</td><td>{{ $r->supplier }}</td><td>{{ $r->document }}</td></tr>
          @empty
            <tr><td colspan="5" class="text-secondary">Zatím nic – naskenuj produkt a naskladni ho.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="pp-card p-3 mb-4">
      <div class="d-flex justify-content-between align-items-center mb-2"><h2 class="h6 mb-0">K expedici</h2><span class="badge text-bg-warning">{{ $toShip->count() }}</span></div>
      @forelse ($toShip as $o)
        <div class="d-flex align-items-center gap-2 py-2 border-top small">
          <a href="{{ route('admin.orders.show', $o) }}" class="fw-bold text-nowrap">#{{ $o->number }}</a>
          <span class="text-secondary text-truncate">{{ $o->name }} · {{ $o->shipping_name }}</span>
          <span class="badge text-bg-{{ $o->status_color }} ms-auto">{{ $o->status_label }}</span>
          <a href="{{ route('admin.orders.label', $o) }}" target="_blank" class="btn btn-sm btn-outline-dark py-0" aria-label="Tisk štítku #{{ $o->number }}"><i class="bi bi-printer"></i></a>
        </div>
      @empty
        <div class="small text-secondary">Všechno je odeslané.</div>
      @endforelse
    </div>
    <div class="pp-card p-3 mb-4">
      <h2 class="h6 mb-2">Dochází</h2>
      @foreach ($low as $p)
        <div class="d-flex justify-content-between small py-1 border-top"><a href="{{ route('admin.warehouse', ['produkt' => $p->id]) }}">{{ $p->name }}</a><b class="{{ $p->stock ? 'text-warning-emphasis' : 'text-danger' }}">{{ $p->stock }} ks</b></div>
      @endforeach
    </div>
    <a href="{{ route('admin.warehouse.shelf') }}" target="_blank" class="btn btn-outline-dark w-100"><i class="bi bi-upc"></i> Vytisknout štítky do regálu (SKU)</a>
  </div>
</div>
@endsection
