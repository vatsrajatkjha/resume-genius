@extends('layouts.app')

@section('content')
<main class="container mx-auto px-4 py-6">
  <h1 class="sr-only">Search results for {{ $q }}</h1>

  {{-- header contains search; avoid duplication here --}}
  @php $type = request('type', 'jobs'); @endphp
  <div class="mt-2">
    <div class="grid grid-cols-5 text-sm">
      @php $tabs = ['jobs' => 'Jobs', 'posts' => 'Posts', 'people' => 'People', 'groups' => 'Groups', 'companies' => 'Companies']; @endphp
      @foreach ($tabs as $key => $label)
        <a href="{{ route('job.search', array_filter(['q' => $q, 'type' => $key])) }}" class="text-center py-2 border rounded-t {{ $type === $key ? 'bg-gray-50 font-medium' : 'bg-white text-muted-foreground' }}">{{ $label }}</a>
      @endforeach
    </div>
  </div>

  <form id="filters" method="GET" action="{{ route('job.search') }}" class="mt-4 flex flex-wrap items-center gap-3">
    <input type="hidden" name="q" value="{{ $q }}">
    <input type="hidden" name="type" value="{{ $type }}">
    <select name="datePosted" class="h-10 rounded-full border px-4 text-sm">
      <option value="" {{ ($filters['datePosted'] ?? '')===''?'selected':'' }}>Date Posted</option>
      <option value="24h" {{ ($filters['datePosted'] ?? '')==='24h'?'selected':'' }}>Past 24 hours</option>
      <option value="week" {{ ($filters['datePosted'] ?? '')==='week'?'selected':'' }}>Past week</option>
    </select>
    <select name="experience" class="h-10 rounded-full border px-4 text-sm">
      <option value="" {{ ($filters['experience'] ?? '')===''?'selected':'' }}>Experience Level</option>
      <option value="entry" {{ ($filters['experience'] ?? '')==='entry'?'selected':'' }}>Entry Level</option>
      <option value="mid" {{ ($filters['experience'] ?? '')==='mid'?'selected':'' }}>Mid-Senior</option>
      <option value="director" {{ ($filters['experience'] ?? '')==='director'?'selected':'' }}>Director</option>
    </select>
    <select name="company" class="h-10 rounded-full border px-4 text-sm">
      <option value="" {{ ($filters['company'] ?? '')===''?'selected':'' }}>Company</option>
      <option value="NVIDIA" {{ ($filters['company'] ?? '')==='NVIDIA'?'selected':'' }}>NVIDIA</option>
      <option value="Microsoft" {{ ($filters['company'] ?? '')==='Microsoft'?'selected':'' }}>Microsoft</option>
      <option value="WorldFirst" {{ ($filters['company'] ?? '')==='WorldFirst'?'selected':'' }}>WorldFirst</option>
    </select>
    <select name="loc" class="h-10 rounded-full border px-4 text-sm">
      <option value="" {{ ($filters['location'] ?? '')===''?'selected':'' }}>Location</option>
      <option value="India" {{ ($filters['location'] ?? '')==='India'?'selected':'' }}>India</option>
      <option value="Pune" {{ ($filters['location'] ?? '')==='Pune'?'selected':'' }}>Pune</option>
      <option value="Gurugram" {{ ($filters['location'] ?? '')==='Gurugram'?'selected':'' }}>Gurugram</option>
    </select>
    <label class="inline-flex items-center gap-2 text-sm">
      <input type="checkbox" name="remoteOnly" value="1" {{ !empty($filters['remoteOnly'])?'checked':'' }}>
      Remote
    </label>
    <label class="inline-flex items-center gap-2 text-sm">
      <input type="checkbox" name="easyApplyOnly" value="1" {{ !empty($filters['easyApplyOnly'])?'checked':'' }}>
      Easy Apply
    </label>
    <button class="h-10 rounded-full border px-4 text-sm text-primary border-primary" type="button" id="reset-filters">All Filters</button>
  </form>

  <div class="mt-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
      <div class="lg:col-span-2 space-y-3">
        @if ($type === 'jobs')
        @forelse ($jobs as $j)
        @php $jobLink = route('job.search', array_filter(['q'=>$q,'type'=>'jobs','jid'=>$j['id']])); @endphp
        <a href="{{ $jobLink }}" class="block border rounded-xl p-4 hover:shadow-md transition-shadow">
          <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
              <h3 class="text-base font-semibold text-gray-900 line-clamp-1">{{ $j['title'] }}</h3>
              <div class="mt-1 flex flex-wrap items-center gap-2 text-sm text-gray-500">
                <span>{{ $j['company'] }}</span>
                <span>• {{ $j['location'] }}</span>
                <span>• Posted {{ $j['postedAtHoursAgo'] }}h ago</span>
              </div>
              <div class="mt-2 flex flex-wrap gap-2">
                @if (!empty($j['promoted']))
                  <span class="chip bg-gray-50 border-gray-200">Promoted</span>
                @endif
                @if (!empty($j['easyApply']))
                  <span class="chip border-pink-200 text-primary">Easy Apply</span>
                @endif
                @foreach (($j['tags'] ?? []) as $t)
                  <span class="chip">{{ $t }}</span>
                @endforeach
              </div>
            </div>
            <div class="flex flex-col items-end gap-2 shrink-0">
              <span class="h-8 inline-flex items-center justify-center rounded-full bg-primary px-3 text-primary-foreground text-xs font-medium shadow">Apply</span>
              <button class="h-8 w-8 rounded-md border">☆</button>
            </div>
          </div>
        </a>
        @empty
        <div class="border rounded-lg p-8 text-sm text-gray-500">No jobs match your filters.</div>
        @endforelse
        @elseif ($type === 'posts')
          <div class="space-y-3">
            @foreach ($posts as $p)
              <div class="border rounded-lg p-4"><p class="font-medium">{{ $p['title'] }}</p><p class="text-sm text-muted-foreground mt-1">by {{ $p['author'] }} • {{ $p['ago'] }}</p></div>
            @endforeach
          </div>
        @elseif ($type === 'people')
          <div class="space-y-3">
            @foreach ($people as $pe)
              <div class="border rounded-lg p-4"><p class="font-medium">{{ $pe['name'] }}</p><p class="text-sm text-muted-foreground">{{ $pe['title'] }} • {{ $pe['connection'] }}</p></div>
            @endforeach
          </div>
        @elseif ($type === 'groups')
          <div class="space-y-3">
            @foreach ($groups as $g)
              <div class="border rounded-lg p-4"><p class="font-medium">{{ $g['name'] }}</p><p class="text-sm text-muted-foreground">{{ number_format($g['members']) }} members</p></div>
            @endforeach
          </div>
        @elseif ($type === 'companies')
          <div class="space-y-3">
            @foreach ($companies as $c)
              <div class="border rounded-lg p-4"><p class="font-medium">{{ $c['name'] }}</p><p class="text-sm text-muted-foreground">{{ $c['industry'] }}</p></div>
            @endforeach
          </div>
        @endif
      </div>
      @if ($type === 'jobs')
      <div>
        @php
          $selectedJobId = request('jid');
          $job = null;
          if (!empty($selectedJobId)) {
            foreach ($jobs as $jj) { if (($jj['id'] ?? '') === $selectedJobId) { $job = $jj; break; } }
          }
          if (!$job) { $job = $jobs[0] ?? null; }
        @endphp
        <div class="sticky top-20 border rounded-xl p-6 space-y-4">
          @if ($job)
          <div>
            <h2 class="text-xl font-bold text-gray-900">{{ $job['title'] }}</h2>
            <p class="text-sm text-gray-500 flex flex-wrap items-center gap-2 mt-1">
              <span>{{ $job['company'] }}</span>
              <span>{{ $job['location'] }}</span>
              <span>{{ $job['type'] }}</span>
            </p>
          </div>
          <div class="flex gap-2">
            <a href="#" class="h-9 inline-flex items-center justify-center rounded-full bg-primary px-4 text-primary-foreground text-sm font-medium shadow hover:bg-primary/90">Apply</a>
            <button class="h-9 inline-flex items-center justify-center rounded-full border px-4 text-sm">Save</button>
          </div>
          <section>
            <h3 class="font-semibold">About the job</h3>
            <p class="mt-2 text-sm text-gray-700">{{ $job['description'] }}</p>
          </section>
          <section>
            <h3 class="font-semibold">What you'll be doing</h3>
            <ul class="mt-2 list-disc pl-5 text-sm space-y-1">
              @foreach (($job['responsibilities'] ?? []) as $r)
                <li>{{ $r }}</li>
              @endforeach
            </ul>
          </section>
          <section>
            <h3 class="font-semibold">Qualifications</h3>
            <ul class="mt-2 list-disc pl-5 text-sm space-y-1">
              @foreach (($job['qualifications'] ?? []) as $q)
                <li>{{ $q }}</li>
              @endforeach
            </ul>
          </section>
          @if (!empty($job['recruiter']))
          <section>
            <h3 class="font-semibold">Recruiter</h3>
            <p class="text-sm text-gray-500 mt-1">{{ $job['recruiter']['name'] }}</p>
          </section>
          @endif
          @else
            <div class="text-sm text-gray-500">Select a job to view details.</div>
          @endif
        </div>
      </div>
      @endif
    </div>

    <!-- @if ($type === 'jobs')
    <div class="mt-10">
      <div class="grid md:grid-cols-2 gap-6">
        <div>
          <h2 class="text-lg font-semibold mb-3">Posts</h2>
          <div class="space-y-3">
            @foreach ($posts as $p)
              <div class="border rounded-lg p-4">
                <p class="font-medium">{{ $p['title'] }}</p>
                <p class="text-sm text-gray-500 mt-1">by {{ $p['author'] }} • {{ $p['ago'] }}</p>
              </div>
            @endforeach
          </div>
        </div>
        <div>
          <h2 class="text-lg font-semibold mb-3">People & Groups</h2>
          <div class="space-y-3">
            @foreach ($people as $pe)
              <div class="border rounded-lg p-4">
                <p class="font-medium">{{ $pe['name'] }}</p>
                <p class="text-sm text-gray-500">{{ $pe['title'] }} • {{ $pe['connection'] }}</p>
              </div>
            @endforeach
            @foreach ($groups as $g)
              <div class="border rounded-lg p-4">
                <p class="font-medium">{{ $g['name'] }}</p>
                <p class="text-sm text-gray-500">{{ number_format($g['members']) }} members</p>
              </div>
            @endforeach
          </div>
        </div>
      </div>
      <div class="mt-6">
        <h2 class="text-lg font-semibold mb-3">Companies</h2>
        <div class="grid md:grid-cols-3 gap-3">
          @foreach ($companies as $c)
            <div class="border rounded-lg p-4">
              <p class="font-medium">{{ $c['name'] }}</p>
              <p class="text-sm text-gray-500">{{ $c['industry'] }}</p>
            </div>
          @endforeach
        </div>
      </div>
    </div>
    @endif -->
  </div>
</main>
<script>
  (function(){
    const form = document.getElementById('filters');
    if (!form) return;
    form.querySelectorAll('select,input[type="checkbox"]').forEach(el=>{
      el.addEventListener('change', ()=> form.submit());
    });
    const reset = document.getElementById('reset-filters');
    reset?.addEventListener('click', ()=>{
      form.querySelectorAll('select').forEach(s=> s.selectedIndex = 0);
      form.querySelectorAll('input[type="checkbox"]').forEach(c=> c.checked = false);
      form.submit();
    });
  })();
</script>
@endsection


