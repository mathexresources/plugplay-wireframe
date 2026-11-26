@extends('admin.layout')
@section('title', ($item ? 'Upravit' : 'Nový').' '.$c->singular)
@section('content')
<a href="{{ route($c->route.'.index') }}" class="small link-secondary"><i class="bi bi-arrow-left"></i> {{ $c->title }}</a>
<h1 class="h3 my-2">{{ $item ? 'Upravit: '.($item->name ?? $item->title ?? $item->code ?? '') : 'Nový '.$c->singular }}</h1>
@if ($item && $item instanceof \App\Models\Product)<a href="{{ route('product.show', $item->slug) }}" target="_blank" class="small"><i class="bi bi-box-arrow-up-right"></i> Zobrazit v e-shopu</a>@endif
<form method="post" enctype="multipart/form-data" action="{{ $item ? route($c->route.'.update', $item->getKey()) : route($c->route.'.store') }}" class="pp-card p-4 mt-3">@csrf @if ($item) @method('put') @endif
  <div class="row g-3">
    @foreach ($fields as $f)
      @php $type = $f['type'] ?? 'text'; $name = $f['name']; $val = old($name, $f['value'] ?? ($item ? $item->$name : ($f['default'] ?? null))); @endphp
      <div class="col-md-{{ $f['col'] ?? 12 }}">
        @if ($type === 'checkbox')
          <div class="form-check form-switch mt-md-4"><input class="form-check-input" type="checkbox" name="{{ $name }}" id="f-{{ $name }}" value="1" @checked($val)><label class="form-check-label" for="f-{{ $name }}">{{ $f['label'] }}</label></div>
        @else
          <label class="form-label small fw-bold" for="f-{{ $name }}">{{ $f['label'] }}</label>
          @switch($type)
            @case('textarea')<textarea class="form-control @error($name) is-invalid @enderror" name="{{ $name }}" id="f-{{ $name }}" rows="4">{{ $val }}</textarea>@break
            @case('html')<textarea class="form-control font-monospace small @error($name) is-invalid @enderror" name="{{ $name }}" id="f-{{ $name }}" rows="12">{{ $val }}</textarea>@break
            @case('number')<input type="number" class="form-control @error($name) is-invalid @enderror" name="{{ $name }}" id="f-{{ $name }}" value="{{ $val }}">@break
            @case('date')<input type="date" class="form-control @error($name) is-invalid @enderror" name="{{ $name }}" id="f-{{ $name }}" value="{{ $val instanceof \Carbon\Carbon ? $val->format('Y-m-d') : $val }}">@break
            @case('select')
              <select class="form-select @error($name) is-invalid @enderror" name="{{ $name }}" id="f-{{ $name }}">@foreach ($f['options'] as $k => $l)<option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $l }}</option>@endforeach</select>@break
            @case('multiselect')
              <div class="border rounded p-2 bg-white" style="max-height:220px;overflow:auto">
                @foreach ($f['options'] as $k => $l)<div class="form-check small"><input class="form-check-input" type="checkbox" name="{{ $name }}[]" value="{{ $k }}" id="f-{{ $name }}-{{ $k }}" @checked(in_array($k, (array) $val))><label class="form-check-label" for="f-{{ $name }}-{{ $k }}">{{ $l }}</label></div>@endforeach
              </div>@break
            @case('image')
              @if ($item && $item->$name)
                <div class="d-flex align-items-center gap-2 mb-2"><img src="{{ \Illuminate\Support\Facades\Storage::url($item->$name) }}" alt="" style="height:80px" class="rounded border">
                  <div class="form-check small"><input class="form-check-input" type="checkbox" name="{{ $name }}_remove" value="1" id="f-{{ $name }}-rm"><label class="form-check-label" for="f-{{ $name }}-rm">Odstranit</label></div></div>
              @endif
              <div class="pp-drop border border-2 rounded p-3 text-center bg-white" tabindex="0" data-for="f-{{ $name }}" style="border-style:dashed!important;cursor:pointer">
                <img class="pp-drop-preview d-none rounded border mb-2" alt="Náhled" style="max-height:140px;max-width:100%">
                <div class="small"><i class="bi bi-clipboard-image fs-4 d-block"></i><b>Vlož obrázek Ctrl+V</b> (v prohlížeči klikni na fotku pravým tlačítkem → Kopírovat obrázek),<br>přetáhni ho sem, nebo <span class="link-primary text-decoration-underline">vyber soubor</span></div>
                <div class="pp-drop-status small text-success mt-1"></div>
              </div>
              <input type="file" accept="image/*" class="d-none @error($name) is-invalid @enderror" name="{{ $name }}" id="f-{{ $name }}">
              <input type="url" class="form-control form-control-sm mt-2 @error($name.'_url') is-invalid @enderror" name="{{ $name }}_url" id="f-{{ $name }}-url" value="{{ old($name.'_url') }}" placeholder="…nebo vlož adresu obrázku (https://…)">
              @error($name.'_url')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
              @once
              @push('scripts')<script>
              (function () {
                const zones = [...document.querySelectorAll('.pp-drop')];
                let active = zones[0];
                const setFile = (zone, file) => {
                  const input = document.getElementById(zone.dataset.for);
                  const ext = (file.type.split('/')[1] || 'png').replace('jpeg', 'jpg');
                  const named = file.name && file.name !== 'image.png' ? file : new File([file], 'vlozeny-obrazek-' + Date.now() + '.' + ext, { type: file.type });
                  const dt = new DataTransfer(); dt.items.add(named); input.files = dt.files;
                  const img = zone.querySelector('.pp-drop-preview'); img.src = URL.createObjectURL(named); img.classList.remove('d-none');
                  zone.querySelector('.pp-drop-status').textContent = 'Obrázek připraven (' + Math.round(named.size / 1024) + ' kB) – ulož formulář.';
                  const url = document.getElementById(zone.dataset.for + '-url'); if (url) url.value = '';
                };
                const setUrl = (zone, src) => {
                  const url = document.getElementById(zone.dataset.for + '-url'); if (!url) return;
                  url.value = src; const img = zone.querySelector('.pp-drop-preview'); img.src = src; img.classList.remove('d-none');
                  zone.querySelector('.pp-drop-status').textContent = 'Obrázek se stáhne z adresy po uložení formuláře.';
                };
                const fromData = (zone, data) => {
                  const file = [...(data.files || [])].find(f => f.type.startsWith('image/'))
                    || [...(data.items || [])].filter(i => i.kind === 'file' && i.type.startsWith('image/')).map(i => i.getAsFile())[0];
                  if (file) { setFile(zone, file); return true; }
                  const html = data.getData && data.getData('text/html'); const m = html && html.match(/<img[^>]+src="([^"]+)"/i);
                  const text = (data.getData && data.getData('text/plain') || '').trim();
                  const src = m ? m[1].replace(/&amp;/g, '&') : (/^https?:\/\/\S+$/i.test(text) ? text : null);
                  if (src && src.startsWith('data:image/')) { fetch(src).then(r => r.blob()).then(b => setFile(zone, b)); return true; }
                  if (src) { setUrl(zone, src); return true; }
                  return false;
                };
                zones.forEach(zone => {
                  const input = document.getElementById(zone.dataset.for);
                  zone.addEventListener('click', () => input.click());
                  zone.addEventListener('focus', () => active = zone);
                  zone.addEventListener('mouseenter', () => active = zone);
                  zone.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); input.click(); } });
                  input.addEventListener('change', () => { if (input.files[0]) setFile(zone, input.files[0]); });
                  ['dragenter', 'dragover'].forEach(ev => zone.addEventListener(ev, e => { e.preventDefault(); zone.classList.add('border-primary'); }));
                  ['dragleave', 'drop'].forEach(ev => zone.addEventListener(ev, () => zone.classList.remove('border-primary')));
                  zone.addEventListener('drop', e => { e.preventDefault(); fromData(zone, e.dataTransfer); });
                });
                // Ctrl+V anywhere on the page – except while typing into a text field
                document.addEventListener('paste', e => {
                  if (!active) return;
                  const t = e.target; const typing = t.matches && t.matches('input:not([type=file]), textarea, [contenteditable]');
                  const hasImage = [...e.clipboardData.items].some(i => i.kind === 'file' && i.type.startsWith('image/'));
                  if (typing && !hasImage) return;
                  if (fromData(active, e.clipboardData)) e.preventDefault();
                });
              })();
              </script>@endpush
              @endonce
              @break
            @case('steps')
              @php $steps = old($name, $item?->$name ?? [['title' => '', 'body' => '']]); @endphp
              <div id="steps" class="vstack gap-2">
                @foreach ($steps as $i => $s)
                  <div class="border rounded p-2 bg-white step-row"><div class="d-flex gap-2 mb-1"><span class="badge text-bg-dark align-self-center step-num">{{ $i + 1 }}</span>
                    <input class="form-control form-control-sm" name="steps[{{ $i }}][title]" value="{{ $s['title'] }}" placeholder="Název kroku" required>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.step-row').remove();renum()" aria-label="Odebrat krok"><i class="bi bi-x"></i></button></div>
                    <textarea class="form-control form-control-sm" name="steps[{{ $i }}][body]" rows="2" placeholder="Popis">{{ $s['body'] }}</textarea></div>
                @endforeach
              </div>
              <button type="button" class="btn btn-sm btn-outline-dark mt-2" onclick="addStep()"><i class="bi bi-plus"></i> Přidat krok</button>
              @push('scripts')<script>
                function renum() { document.querySelectorAll('#steps .step-row').forEach((r, i) => { r.querySelector('.step-num').textContent = i + 1; r.querySelectorAll('[name]').forEach(el => el.name = el.name.replace(/steps\[\d+\]/, `steps[${i}]`)); }); }
                function addStep() { const t = document.querySelector('#steps .step-row').cloneNode(true); t.querySelectorAll('input,textarea').forEach(el => el.value = ''); document.getElementById('steps').appendChild(t); renum(); }
              </script>@endpush
              @break
            @default<input type="text" class="form-control @error($name) is-invalid @enderror" name="{{ $name }}" id="f-{{ $name }}" value="{{ $val }}">
          @endswitch
          @error($name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
          @if (! empty($f['help']))<div class="form-text">{{ $f['help'] }}</div>@endif
        @endif
      </div>
    @endforeach
  </div>
  <div class="d-flex gap-2 mt-4"><button class="btn btn-dark">Uložit</button><a href="{{ route($c->route.'.index') }}" class="btn btn-outline-dark">Zpět</a></div>
</form>
@endsection
