<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Project &amp; Opportunity Marketplace for CS/IT Diploma Students — find projects, internships, and track your progress." />
  <meta name="theme-color" content="#6366f1" />
  <title>@yield('title', 'CS/IT Project Marketplace') 🚀</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/app.css') }}" />
  @stack('styles')
</head>
<body>

<div class="app-shell">
  <div class="main-content">
    @yield('content')
  </div>

  @if(session('profile'))
  @php $currentRoute = request()->route()->getName(); @endphp
  <nav class="tab-nav">
    {{-- Feed --}}
    <a href="{{ route('feed') }}" id="tab-feed"
       class="tab-btn {{ $currentRoute === 'feed' ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <rect x="3" y="3" width="7" height="7" rx="1"/>
        <rect x="14" y="3" width="7" height="7" rx="1"/>
        <rect x="3" y="14" width="7" height="7" rx="1"/>
        <rect x="14" y="14" width="7" height="7" rx="1"/>
      </svg>
      <span>Feed</span>
    </a>

    {{-- Internships --}}
    <a href="{{ route('internships') }}" id="tab-internships"
       class="tab-btn {{ $currentRoute === 'internships' ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <rect x="2" y="7" width="20" height="14" rx="2"/>
        <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
      </svg>
      <span>Internships</span>
    </a>

    {{-- My Projects --}}
    <a href="{{ route('my-projects') }}" id="tab-projects"
       class="tab-btn {{ $currentRoute === 'my-projects' ? 'active' : '' }}" style="position:relative;">
      <div style="position:relative;">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M9 11l3 3L22 4"/>
          <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
        </svg>
        @php $inProgress = count(array_filter(session('my_projects', []), fn($v) => $v === 'started')); @endphp
        @if($inProgress > 0)
          <div class="tab-badge">{{ $inProgress }}</div>
        @endif
      </div>
      <span>My Projects</span>
    </a>

    {{-- Profile --}}
    <a href="{{ route('profile') }}" id="tab-profile"
       class="tab-btn {{ $currentRoute === 'profile' ? 'active' : '' }}">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
        <circle cx="12" cy="7" r="4"/>
      </svg>
      <span>Profile</span>
    </a>
  </nav>
  @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js" defer></script>
<script src="{{ asset('js/app.js') }}" defer></script>
@stack('scripts')
</body>
</html>
