@php
  $hideLocation = $hideLocation ?? false;
  $hideButton = $hideButton ?? false;
  $initial = request('q');
  $initialLocation = request('loc');
@endphp

<div class="mx-auto w-full max-w-3xl">
  <form method="GET" action="{{ route('job.search') }}" class="grid grid-cols-1 md:grid-cols-[1fr_220px_auto] gap-2 items-center relative">
    <div class="relative">
      <input name="q" value="{{ $initial }}" placeholder="Search (use AND, OR, NOT)" aria-label="Search terms" class="input-rounded" />
      <button type="button" id="clear-q" class="absolute right-4 top-1/2 -translate-y-1/2 text-muted-foreground hover:text-foreground hidden">×</button>
    </div>
    @unless ($hideLocation)
    <div class="relative">
      <input name="loc" value="{{ $initialLocation }}" placeholder="Location (e.g., India)" aria-label="Location" class="input-rounded" />
      <button type="button" id="clear-loc" class="absolute right-4 top-1/2 -translate-y-1/2 text-muted-foreground hover:text-foreground hidden">×</button>
    </div>
    @endunless
    @unless ($hideButton)
    <div class="md:ml-2">
      <button class="h-11 inline-flex items-center justify-center rounded-full bg-primary px-5 text-primary-foreground text-sm font-medium shadow hover:bg-primary/90">Search</button>
    </div>
    @endunless
  </form>

  <div id="suggestions" class="hidden suggestion-panel absolute left-1/2 -translate-x-1/2 mt-2 w-[calc(100%-2rem)] z-50"></div>
</div>

<script>
  (function(){
    const q = document.querySelector('input[name="q"]');
    const clearQ = document.getElementById('clear-q');
    const loc = document.querySelector('input[name="loc"]');
    const clearLoc = document.getElementById('clear-loc');
    const sug = document.getElementById('suggestions');

    function updateClearButtons(){
      if (q) clearQ.classList.toggle('hidden', !q.value);
      if (loc && clearLoc) clearLoc.classList.toggle('hidden', !loc.value);
    }
    updateClearButtons();
    clearQ?.addEventListener('click', ()=>{ q.value=''; updateClearButtons(); sug.classList.add('hidden'); sug.innerHTML=''; });
    clearLoc?.addEventListener('click', ()=>{ loc.value=''; updateClearButtons(); });

    let debounceId;
    q?.addEventListener('input', ()=>{
      updateClearButtons();
      clearTimeout(debounceId);
      const val = q.value.trim();
      if (!val){ sug.classList.add('hidden'); sug.innerHTML=''; return; }
      debounceId = setTimeout(async ()=>{
        try {
          const res = await fetch(`/api/suggestions?q=${encodeURIComponent(val)}`);
          if (!res.ok) throw new Error('bad');
          const items = await res.json();
          sug.innerHTML = `
            <div class="px-4 py-2 text-xs text-muted-foreground">Suggestions</div>
            <ul class="max-h-80 overflow-auto">
              ${items.map(s=>`
                <li class="border-t first:border-t-0">
                  <a href="${s.href || ('{{ route('job.search') }}' + '?q=' + encodeURIComponent(s.label))}" class="suggestion-item">
                    <div class="flex items-center gap-3">
                      <span class="inline-flex h-6 w-6 items-center justify-center rounded bg-gray-100 text-[10px] font-bold text-foreground">${s.icon || ''}</span>
                      <div>
                        <p class="text-sm font-medium text-primary">${s.label}</p>
                        ${s.sublabel ? `<p class="text-xs text-muted-foreground">${s.type || ''} • ${s.sublabel}</p>` : ''}
                      </div>
                    </div>
                  </a>
                </li>`).join('')}
            </ul>
            <div class="border-t p-2 text-right">
              <a class="text-primary text-sm px-3 py-1" href="{{ route('job.search') }}?q=${encodeURIComponent(val)}">See all results</a>
            </div>`;
          sug.classList.remove('hidden');
        } catch(e){ sug.classList.add('hidden'); sug.innerHTML=''; }
      }, 250);
    });

    document.addEventListener('click', (e)=>{
      if (!sug.contains(e.target) && !q.contains(e.target)){
        sug.classList.add('hidden');
      }
    });
  })();
</script>


