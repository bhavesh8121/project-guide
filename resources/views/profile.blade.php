@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
@php
  $years   = ['1st Year', '2nd Year', '3rd Year'];
  $skills  = ['HTML/CSS','JavaScript','Python','C','C++','Java','React','Node.js','SQL','Arduino','Git'];
  $interestOpts = ['Web Development','Machine Learning','IoT','Mobile Apps','Game Development','Cybersecurity','Data Analytics','Automation','UI/UX Design'];
  $yearLabel = $years[$profile['year'] - 1] ?? ('Year ' . $profile['year']);
@endphp

<div x-data="profileApp({{ json_encode($profile) }})">

  @if(session('success'))
  <div style="margin:12px 16px 0;padding:10px 14px;border-radius:10px;background:rgba(22,163,74,.12);border:1px solid rgba(22,163,74,.3);color:#16a34a;font-size:13px;font-weight:600;">
    ✅ {{ session('success') }}
  </div>
  @endif

  <div style="padding:16px 16px 0;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding-bottom:16px;">
      <h1 class="section-header" style="padding:0;">My Profile</h1>
      <button x-show="!editing" type="button"
              @click="editing = true; local = JSON.parse(JSON.stringify(profile))"
              style="padding:8px 16px;border-radius:10px;border:1.5px solid var(--color-primary);background:rgba(99,102,241,.08);color:#6366f1;font-size:13px;font-weight:600;cursor:pointer;font-family:var(--font-main);">
        Edit
      </button>
    </div>
  </div>

  {{-- Skill Constellation --}}
  <div style="margin:0 16px 16px;background:var(--color-card);border-radius:16px;border:1.5px solid var(--color-border);overflow:hidden;box-shadow:var(--shadow-sm);">
    <div style="padding:12px 16px 0;font-size:13px;color:#64748b;">Skill constellation</div>
    <div style="position:relative;height:140px;padding:0 16px;">
      <div id="constellation-canvas" class="constellation-container" style="width:100%;height:100%;"></div>
    </div>
    <div style="padding:0 16px 12px;font-size:12px;color:#64748b;text-align:center;"
         x-text="(editing ? local.skills : profile.skills || []).length + ' skills selected · Glowing = your skill'"></div>
  </div>
  <div id="constellation-data"
       :data-skills="JSON.stringify(editing ? local.skills : profile.skills || [])"
       style="display:none;"></div>

  {{-- View mode --}}
  <div x-show="!editing" style="padding:0 16px;">
    <div class="card" style="padding:16px;margin-bottom:12px;">
      <div style="font-size:12px;color:#64748b;margin-bottom:4px;text-transform:uppercase;letter-spacing:1px;">Year</div>
      <div style="font-size:18px;font-weight:700;">{{ $yearLabel }}</div>
    </div>

    <div class="card" style="padding:16px;margin-bottom:12px;">
      <div style="font-size:12px;color:#64748b;margin-bottom:10px;text-transform:uppercase;letter-spacing:1px;">
        Skills ({{ count($profile['skills'] ?? []) }})
      </div>
      <div style="display:flex;flex-wrap:wrap;gap:8px;">
        @foreach($profile['skills'] ?? [] as $s)
          <span class="badge" style="background:rgba(99,102,241,.10);color:#6366f1;border:1.5px solid rgba(99,102,241,.25);">{{ $s }}</span>
        @endforeach
      </div>
    </div>

    <div class="card" style="padding:16px;margin-bottom:20px;">
      <div style="font-size:12px;color:#64748b;margin-bottom:10px;text-transform:uppercase;letter-spacing:1px;">
        Interests ({{ count($profile['interests'] ?? []) }})
      </div>
      <div style="display:flex;flex-wrap:wrap;gap:8px;">
        @foreach($profile['interests'] ?? [] as $i)
          <span class="badge" style="background:rgba(6,182,212,.10);color:#0891b2;border:1.5px solid rgba(6,182,212,.22);">{{ $i }}</span>
        @endforeach
      </div>
    </div>

    {{-- Reset --}}
    <form method="POST" action="{{ route('reset') }}" onsubmit="return confirm('Reset everything and start over?')">
      @csrf
      <button type="submit" class="btn-danger" style="margin-bottom:24px;">🔄 Reset & Start Over</button>
    </form>
  </div>

  {{-- Edit mode --}}
  <div x-show="editing" x-cloak style="padding:0 16px;display:none;">
    <form method="POST" action="{{ route('profile.update') }}" id="profile-form">
      @csrf

      {{-- Year --}}
      <div style="margin-bottom:20px;">
        <div style="font-size:13px;font-weight:600;color:#94a3b8;margin-bottom:10px;text-transform:uppercase;letter-spacing:.5px;">Year</div>
        <div style="display:flex;gap:8px;">
          @foreach($years as $i => $y)
            <button type="button"
                    :class="local.year === {{ $i + 1 }} ? 'selected' : ''"
                    @click="local.year = {{ $i + 1 }}; updateConstellation()"
                    style="flex:1;padding:10px 8px;border-radius:10px;font-size:13px;font-weight:600;cursor:pointer;font-family:var(--font-main);transition:all .2s;"
                    :style="local.year === {{ $i + 1 }}
                      ? 'border:2px solid var(--color-primary);background:rgba(99,102,241,.08);color:var(--color-primary);'
                      : 'border:2px solid #e0e7ff;background:#fff;color:var(--color-muted);'">
              {{ $y }}
            </button>
          @endforeach
        </div>
        <input type="hidden" name="year" :value="local.year">
      </div>

      {{-- Skills --}}
      <div style="margin-bottom:20px;">
        <div style="font-size:13px;font-weight:600;color:#94a3b8;margin-bottom:10px;text-transform:uppercase;letter-spacing:.5px;">Skills</div>
        <div style="display:flex;flex-wrap:wrap;gap:8px;">
          @foreach($skills as $s)
            <button type="button"
                    :class="local.skills.includes('{{ $s }}') ? 'selected' : ''"
                    @click="toggleSkill('{{ $s }}')"
                    class="chip">
              {{ $s }}
            </button>
          @endforeach
        </div>
        <template x-for="s in local.skills">
          <input type="hidden" name="skills[]" :value="s">
        </template>
      </div>

      {{-- Interests --}}
      <div style="margin-bottom:24px;">
        <div style="font-size:13px;font-weight:600;color:#94a3b8;margin-bottom:10px;text-transform:uppercase;letter-spacing:.5px;">Interests</div>
        <div style="display:flex;flex-wrap:wrap;gap:8px;">
          @foreach($interestOpts as $int)
            <button type="button"
                    :class="local.interests.includes('{{ $int }}') ? 'selected' : ''"
                    @click="toggleInterest('{{ $int }}')"
                    class="chip">
              {{ $int }}
            </button>
          @endforeach
        </div>
        <template x-for="i in local.interests">
          <input type="hidden" name="interests[]" :value="i">
        </template>
      </div>

      {{-- Actions --}}
      <div style="display:flex;gap:10px;padding-bottom:24px;">
        <button type="button" class="btn-ghost" style="flex:1;" @click="editing = false">Cancel</button>
        <button type="submit" class="btn-primary" style="flex:2;">Save Changes</button>
      </div>
    </form>
  </div>

</div>

@push('scripts')
<script>
function profileApp(profile) {
  return {
    profile,
    editing: false,
    local: JSON.parse(JSON.stringify(profile)),

    toggleSkill(s) {
      const idx = this.local.skills.indexOf(s);
      if (idx >= 0) this.local.skills.splice(idx, 1);
      else this.local.skills.push(s);
      this.updateConstellation();
    },

    toggleInterest(i) {
      const idx = this.local.interests.indexOf(i);
      if (idx >= 0) this.local.interests.splice(idx, 1);
      else this.local.interests.push(i);
    },

    updateConstellation() {
      this.$nextTick(() => {
        const skills = this.editing ? this.local.skills : this.profile.skills || [];
        renderConstellation('constellation-canvas', skills);
      });
    }
  };
}

document.addEventListener('DOMContentLoaded', () => {
  const skills = @json($profile['skills'] ?? []);
  renderConstellation('constellation-canvas', skills);
});
</script>
@endpush

<style>[x-cloak]{display:none!important;}</style>
@endsection
