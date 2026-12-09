<!doctype html>
<html lang="cs"><head><meta charset="utf-8"><title>Štítek #{{ $order->number }}</title>
<link href="{{ asset('vendor/fonts/fonts.css') }}" rel="stylesheet">
<style>
  @page { size: 100mm 150mm; margin: 0; }
  * { box-sizing: border-box; }
  body { margin: 0; font-family: Inter, Arial, sans-serif; color: #000; background: #e9ecf1; }
  .label { width: 100mm; height: 150mm; background: #fff; margin: 10mm auto; padding: 6mm; display: flex; flex-direction: column; gap: 4mm; border: 1px dashed #999; }
  .row { display: flex; justify-content: space-between; align-items: flex-start; }
  .logo { font: 700 20pt "Space Grotesk", Arial, sans-serif; letter-spacing: -.5pt; }
  .box { border: 2px solid #000; border-radius: 2mm; padding: 3mm; }
  .to { font-size: 15pt; font-weight: 700; line-height: 1.25; }
  .small { font-size: 8.5pt; }
  .method { font-size: 12pt; font-weight: 700; text-transform: uppercase; }
  .bc { text-align: center; } .bc svg { width: 100%; height: 26mm; }
  .num { font: 700 16pt monospace; letter-spacing: 2pt; text-align: center; }
  ul { margin: 0; padding-left: 4mm; font-size: 8.5pt; }
  .toolbar { text-align: center; font-size: 11pt; }
  @media print { body { background: #fff; } .label { margin: 0; border: 0; } .toolbar { display: none; } }
</style></head>
<body>
<div class="toolbar"><p>Štítek 100 × 150 mm pro termotiskárnu · <button onclick="print()">Vytisknout</button></p></div>
<div class="label">
  <div class="row"><div class="logo">PlugPlay.cz</div><div class="small" style="text-align:right">Odesílatel: PlugPlay.cz<br>školní projekt – neodesílá se</div></div>
  <div class="method">{{ $order->shipping_name }}{{ $order->payment_code === 'cod' ? ' · DOBÍRKA '.czk($order->total) : '' }}</div>
  <div class="box">
    <div class="small">Příjemce</div>
    <div class="to">{{ $order->name }}<br>
      @if ($order->pickup_point)Výdejní místo: {{ $order->pickup_point }}@else{{ $order->street }}<br>{{ $order->zip }} {{ $order->city }}@endif
    </div>
    <div class="small">{{ $order->phone }}</div>
  </div>
  <div class="bc">{!! \App\Support\Barcode::svg($order->number, 80, 2) !!}</div>
  <div class="num">{{ $order->number }}</div>
  <div class="small"><b>Obsah ({{ $order->items->sum('quantity') }} ks):</b>
    <ul>@foreach ($order->items->take(5) as $i)<li>{{ $i->quantity }}× {{ \Illuminate\Support\Str::limit($i->name, 48) }}</li>@endforeach @if ($order->items->count() > 5)<li>…</li>@endif</ul></div>
</div>
<script>if (location.hash === '#tisk') print();</script>
</body></html>
