<div class="pp-drop border border-2 rounded p-3 text-center bg-white" tabindex="0" style="border-style:dashed!important;cursor:pointer">
  <img class="pp-drop-preview d-none rounded border mb-2" alt="Náhled" style="max-height:140px;max-width:100%">
  <div class="small"><i class="bi bi-clipboard-image fs-4 d-block"></i><b>{{ $label ?? 'Vlož obrázek Ctrl+V' }}</b> (v prohlížeči klikni na fotku pravým tlačítkem → Kopírovat obrázek),<br>přetáhni ho sem, nebo <span class="link-primary text-decoration-underline">vyber {{ ($multiple ?? false) ? 'soubory' : 'soubor' }}</span></div>
  <div class="pp-drop-status small text-success mt-1"></div>
</div>
