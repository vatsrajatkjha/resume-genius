<header class="sticky top-0 z-40 border-b bg-background/95 backdrop-blur supports-[backdrop-filter]:bg-background/80">
  <div class="container mx-auto flex h-14 items-center gap-3 px-4">
    <a href="{{ route('job.index') }}" class="flex items-center gap-2 font-semibold">
      <span class="text-primary">JobPortal</span>
    </a>
    <div class="hidden md:flex flex-1 items-center">
      <div class="w-full max-w-2xl">
        @include('job.partials.searchbar', ['hideLocation' => request()->routeIs('job.index'), 'hideButton' => request()->routeIs('job.index')])
      </div>
    </div>
    <nav class="ml-auto flex items-center gap-4 text-sm">
      <a href="{{ route('job.index') }}" class="hover:text-primary {{ request()->routeIs('job.index') ? 'text-primary font-medium' : '' }}">Home</a>
      <a href="{{ route('job.search', ['q' => 'jobs']) }}" class="hover:text-primary {{ request()->routeIs('job.search') ? 'text-primary font-medium' : '' }}">Jobs</a>
      <a href="{{ route('resume.index') }}" class="hover:text-primary {{ request()->routeIs('resume.index') ? 'text-primary font-medium' : '' }}">Resume Builder</a>
    </nav>
  </div>
</header>


