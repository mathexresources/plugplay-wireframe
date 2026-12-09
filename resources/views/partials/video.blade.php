{{-- $id YouTube id, $title "název – autor", $url original link. Loads YouTube only after a click. --}}
<figure class="mb-0">
  <div class="pp-video ratio ratio-16x9 rounded overflow-hidden border border-2 border-dark bg-dark">
    <button type="button" class="pp-video-play btn p-0 border-0 w-100 h-100" data-id="{{ $id }}" aria-label="Přehrát video: {{ $title ?: 'video z YouTube' }}"
      onclick="const f=document.createElement('iframe');f.src='https://www.youtube-nocookie.com/embed/'+this.dataset.id+'?autoplay=1&rel=0';f.title=this.getAttribute('aria-label');f.allow='autoplay; encrypted-media; picture-in-picture; fullscreen';f.allowFullscreen=true;f.className='w-100 h-100 border-0';this.replaceWith(f)">
      <img src="https://i.ytimg.com/vi/{{ $id }}/hqdefault.jpg" alt="" loading="lazy" class="w-100 h-100" style="object-fit:cover;opacity:.75">
      <span class="position-absolute top-50 start-50 translate-middle text-white text-center"><i class="bi bi-play-circle-fill" style="font-size:3.5rem"></i><span class="d-block small fw-bold">Přehrát z YouTube</span></span>
    </button>
  </div>
  <figcaption class="small text-secondary mt-1"><i class="bi bi-youtube text-danger"></i> {{ $title ?: 'Video z YouTube' }} · <a href="{{ $url }}" target="_blank" rel="noopener" class="link-secondary">otevřít na YouTube</a>
    <span class="d-block">Video je od jiného autora a ukazuje podobnou montáž – slouží pro ilustraci postupu.</span></figcaption>
</figure>
