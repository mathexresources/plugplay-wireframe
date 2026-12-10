<!doctype html>
<html lang="cs"><head><meta charset="utf-8"><title>Štítky do regálu</title>
<link href="{{ asset('vendor/fonts/fonts.css') }}" rel="stylesheet">
<style>
  @page { size: 62mm 29mm; margin: 0; }
  body { margin: 0; font-family: Inter, Arial, sans-serif; }
  .lbl { width: 62mm; height: 29mm; padding: 1.5mm 2.5mm; box-sizing: border-box; page-break-after: always; display: flex; flex-direction: column; justify-content: space-between; border-bottom: 1px dashed #bbb; }
  .n { font-size: 7.5pt; font-weight: 600; line-height: 1.15; max-height: 2.4em; overflow: hidden; }
  .lbl svg { width: 100%; height: 13mm; }
  .s { font: 700 8pt monospace; text-align: center; }
  @media print { .lbl { border: 0; } }
</style></head>
<body>
@foreach ($products as $p)
  <div class="lbl"><div class="n">{{ $p->name }}</div>{!! \App\Support\Barcode::svg($p->sku, 50, 1.5) !!}<div class="s">{{ $p->sku }}</div></div>
@endforeach
</body></html>
