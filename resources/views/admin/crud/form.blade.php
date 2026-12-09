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
              <div class="pp-drop-wrap">
                @include('admin.crud.drop-zone')
                <input type="file" accept="image/*" class="d-none @error($name) is-invalid @enderror" name="{{ $name }}" id="f-{{ $name }}">
                <input type="url" class="pp-drop-url form-control form-control-sm mt-2 @error($name.'_url') is-invalid @enderror" name="{{ $name }}_url" value="{{ old($name.'_url') }}" placeholder="…nebo vlož adresu obrázku (https://…)">
              </div>
              @error($name.'_url')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
              @break
            @case('steps')
              @php $steps = old($name, $item?->$name ?? [['title' => '', 'body' => '']]); @endphp
              <div id="steps" class="vstack gap-2">
                @foreach ($steps as $i => $s)
                  <div class="border rounded p-2 bg-white step-row">
                    <div class="d-flex gap-2 mb-1"><span class="badge text-bg-dark align-self-center step-num">{{ $i + 1 }}</span>
                      <input class="form-control form-control-sm" name="steps[{{ $i }}][title]" value="{{ $s['title'] ?? '' }}" placeholder="Název kroku" required>
                      <button type="button" class="btn btn-sm btn-outline-secondary" onclick="moveStep(this,-1)" aria-label="Posunout nahoru"><i class="bi bi-arrow-up"></i></button>
                      <button type="button" class="btn btn-sm btn-outline-secondary" onclick="moveStep(this,1)" aria-label="Posunout dolů"><i class="bi bi-arrow-down"></i></button>
                      <button type="button" class="btn btn-sm btn-outline-danger" onclick="if(document.querySelectorAll('#steps .step-row').length>1){this.closest('.step-row').remove();renum()}" aria-label="Odebrat krok"><i class="bi bi-x"></i></button></div>
                    <div class="row g-2">
                      <div class="col-md-8"><textarea class="form-control form-control-sm h-100" name="steps[{{ $i }}][body]" rows="3" placeholder="Popis">{{ $s['body'] ?? '' }}</textarea></div>
                      <div class="col-md-4 pp-drop-wrap">
                        <input type="hidden" class="step-keep" name="steps[{{ $i }}][image]" value="{{ $s['image'] ?? '' }}">
                        <input type="hidden" class="step-ill" name="steps[{{ $i }}][illustration]" value="{{ ! empty($s['illustration']) ? 1 : '' }}">
                        <div class="pp-drop border border-2 rounded p-2 text-center bg-light small" tabindex="0" style="border-style:dashed!important;cursor:pointer">
                          <img class="pp-drop-preview rounded border {{ empty($s['image']) ? 'd-none' : '' }}" alt="" style="max-height:80px;max-width:100%" src="{{ \App\Models\Guide::stepImageUrl($s) }}">
                          <div><i class="bi bi-clipboard-image"></i> Fotka kroku: Ctrl+V / přetáhni / klikni</div>
                          @if (! empty($s['illustration']))<span class="badge text-bg-light border step-ill-badge">ilustrace</span>@endif
                          <div class="pp-drop-status small"></div>
                        </div>
                        <input type="file" accept="image/*" class="d-none" name="steps[{{ $i }}][image_file]">
                        <input type="url" class="pp-drop-url form-control form-control-sm mt-1" name="steps[{{ $i }}][image_url]" placeholder="…nebo adresa obrázku">
                        @if (! empty($s['image']))<button type="button" class="btn btn-link btn-sm p-0 link-danger step-rm" onclick="const w=this.closest('.pp-drop-wrap');w.querySelector('.step-keep').value='';w.querySelector('.step-ill').value='';w.querySelector('.pp-drop-preview').classList.add('d-none');this.remove()">Odebrat fotku</button>@endif
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
              <button type="button" class="btn btn-sm btn-outline-dark mt-2" onclick="addStep()"><i class="bi bi-plus"></i> Přidat krok</button>
              @push('scripts')<script>
                function renum() { document.querySelectorAll('#steps .step-row').forEach((r, i) => { r.querySelector('.step-num').textContent = i + 1; r.querySelectorAll('[name]').forEach(el => el.name = el.name.replace(/steps\[\d+\]/, `steps[${i}]`)); }); }
                function moveStep(btn, dir) { const r = btn.closest('.step-row'); const sib = dir < 0 ? r.previousElementSibling : r.nextElementSibling; if (!sib) return; dir < 0 ? sib.before(r) : sib.after(r); renum(); }
                function addStep() {
                  const t = document.querySelector('#steps .step-row').cloneNode(true);
                  t.querySelectorAll('input,textarea').forEach(el => { if (el.type === 'file') { el.value = ''; } else el.value = ''; });
                  const img = t.querySelector('.pp-drop-preview'); img.removeAttribute('src'); img.classList.add('d-none');
                  t.querySelectorAll('.step-ill-badge,.step-rm').forEach(el => el.remove()); t.querySelector('.pp-drop-status').textContent = '';
                  document.getElementById('steps').appendChild(t); renum();
                }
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
@if ($item instanceof \App\Models\Product)
  @include('admin.products.gallery', ['product' => $item])
@endif
@endsection
