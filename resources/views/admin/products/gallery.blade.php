<div class="pp-card p-4 mt-4" id="galerie">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h5 mb-0">Galerie: fotky z montáže a detailu <span class="text-secondary fs-6">{{ $product->images->count() }}</span></h2>
    @if ($product->youtube_id)<span class="small text-secondary"><i class="bi bi-youtube"></i> Video: {{ $product->video_title ?: $product->video_url }}</span>@endif
  </div>
  @if ($product->images->isNotEmpty())
    <div class="row row-cols-2 row-cols-md-4 row-cols-xl-6 g-3 mb-3">
      @foreach ($product->images as $img)
        <div class="col"><div class="border rounded p-2 bg-white h-100 d-flex flex-column">
          <img src="{{ $img->url }}" alt="" class="rounded mb-2" style="width:100%;aspect-ratio:4/3;object-fit:cover">
          <form method="post" action="{{ route('admin.products.images.update', [$product, $img]) }}" class="d-flex gap-1 mb-1">@csrf @method('put')
            <input class="form-control form-control-sm" name="caption" value="{{ $img->caption }}" placeholder="Popisek" aria-label="Popisek">
            <button class="btn btn-sm btn-outline-dark" aria-label="Uložit popisek"><i class="bi bi-check"></i></button></form>
          <div class="d-flex gap-1 mt-auto">
            <form method="post" action="{{ route('admin.products.images.move', [$product, $img]) }}">@csrf<input type="hidden" name="dir" value="-1"><button class="btn btn-sm btn-outline-secondary" aria-label="Doleva" @disabled($loop->first)><i class="bi bi-arrow-left"></i></button></form>
            <form method="post" action="{{ route('admin.products.images.move', [$product, $img]) }}">@csrf<input type="hidden" name="dir" value="1"><button class="btn btn-sm btn-outline-secondary" aria-label="Doprava" @disabled($loop->last)><i class="bi bi-arrow-right"></i></button></form>
            <form method="post" action="{{ route('admin.products.images.destroy', [$product, $img]) }}" class="ms-auto" data-confirm="Smazat fotku?">@csrf @method('delete')<button class="btn btn-sm btn-outline-danger" aria-label="Smazat"><i class="bi bi-trash"></i></button></form>
          </div>
        </div></div>
      @endforeach
    </div>
  @endif
  <div class="pp-drop-wrap" data-upload="{{ route('admin.products.images.store', $product) }}">
    @include('admin.crud.drop-zone', ['label' => 'Přidej fotky Ctrl+V – každá vložená fotka se hned nahraje', 'multiple' => true])
    <input type="file" accept="image/*" multiple class="d-none">
    <input type="url" class="pp-drop-url form-control form-control-sm mt-2" placeholder="…nebo vlož adresu obrázku (https://…) a stiskni Enter" onkeydown="if(event.key==='Enter'){event.preventDefault();const w=this.closest('.pp-drop-wrap');const fd=new FormData();fd.append('url',this.value);fetch(w.dataset.upload,{method:'POST',body:fd,headers:{'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content,Accept:'application/json'}}).then(r=>r.json().then(d=>{if(!r.ok)throw new Error(d.message);location.reload()})).catch(e=>{w.querySelector('.pp-drop-status').textContent=e.message;w.querySelector('.pp-drop-status').className='pp-drop-status small mt-1 text-danger'})}">
  </div>
  <div class="small text-secondary mt-2">Fotky se zobrazí v detailu produktu pod hlavní fotkou. Video nastavíš výše v poli „Odkaz na video“ (YouTube).</div>
</div>
