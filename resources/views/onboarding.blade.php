@extends('layouts.app')
@section('title', 'Welcome')

@section('content')
<div style="min-height:100vh;display:flex;flex-direction:column;position:relative;overflow:hidden;background:var(--color-bg);"
     x-data="onboarding()" x-init="init()">

  {{-- Background blobs --}}
  <div class="onboard-bg">
    <div class="onboard-blob" style="width:300px;height:300px;background:#6366f1;top:-100px;left:-100px;"></div>
    <div class="onboard-blob" style="width:200px;height:200px;background:#a855f7;bottom:-50px;right:-50px;"></div>
    <div class="onboard-blob" style="width:150px;height:150px;background:#06b6d4;top:50%;right:10%;"></div>
  </div>

  {{-- Main form content --}}
  <div style="position:relative;z-index:10;display:flex;flex-direction:column;flex:1;padding:20px;max-width:480px;margin:0 auto;width:100%;">

    {{-- Header --}}
    <div style="padding-top:48px;padding-bottom:24px;text-align:center;">
      <div style="display:inline-flex;align-items:center;gap:8px;padding:6px 14px;border-radius:999px;margin-bottom:16px;background:rgba(99,102,241,.10);border:1.5px solid rgba(99,102,241,.25);">
        <span style="font-size:12px;color:#6366f1;font-weight:700;">CS/IT Marketplace</span>
      </div>
      <h1 style="font-size:28px;font-weight:800;margin-bottom:8px;" class="gradient-text">
        <span x-text="titles[step]"></span>
      </h1>
      <p style="color:var(--color-muted-dark);font-size:14px;" x-text="subtitles[step]"></p>
    </div>

    {{-- Progress dots --}}
    <div style="display:flex;justify-content:center;gap:8px;margin-bottom:32px;">
      <div class="progress-dot" :style="step >= 0 ? 'width:24px;background:var(--color-primary)' : 'width:8px'" style="width:8px;"></div>
      <div class="progress-dot" :style="step >= 1 ? 'width:24px;background:var(--color-primary)' : 'width:8px'" style="width:8px;"></div>
      <div class="progress-dot" :style="step >= 2 ? 'width:24px;background:var(--color-primary)' : 'width:8px'" style="width:8px;"></div>
    </div>

    {{-- Step 0: Year --}}
    <div x-show="step === 0" x-transition class="animate-fadeInUp" style="display:flex;flex-direction:column;gap:12px;">
      <template x-for="(yr, i) in years" :key="i">
        <button type="button" class="year-card" :class="year === (i+1) ? 'selected' : ''"
                @click="year = i + 1">
          <span style="font-size:22px;" x-text="[' 🌱','🚀','🎯'][i]"></span>
          <div>
            <div style="font-size:16px;font-weight:600;" x-text="yr"></div>
            <div style="font-size:12px;color:#64748b;" x-text="['Just getting started','Building real projects','Final year — placement time'][i]"></div>
          </div>
        </button>
      </template>
    </div>

    {{-- Step 1: Skills --}}
    <div x-show="step === 1" x-transition class="animate-fadeInUp">
      <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px;">
        <template x-for="s in allSkills" :key="s">
          <button type="button" class="chip" :class="skills.includes(s) ? 'selected' : ''"
                  @click="toggleArr(skills, s)">
            <span x-text="s"></span>
          </button>
        </template>
      </div>
      {{-- Constellation preview --}}
      <div x-show="skills.length > 0">
        <div style="font-size:12px;color:#64748b;margin-bottom:6px;text-align:center;">Your skill constellation</div>
        <div style="position:relative;background:var(--color-card);border:1.5px solid var(--color-border);border-radius:14px;overflow:hidden;height:120px;">
          <div id="constellation-canvas" class="constellation-container" style="width:100%;height:100%;"></div>
        </div>
      </div>
    </div>

    {{-- Step 2: Interests --}}
    <div x-show="step === 2" x-transition class="animate-fadeInUp">
      <div style="display:flex;flex-wrap:wrap;gap:8px;">
        <template x-for="interest in allInterests" :key="interest">
          <button type="button" class="chip" :class="interests.includes(interest) ? 'selected' : ''"
                  @click="toggleArr(interests, interest)">
            <span x-text="interest"></span>
          </button>
        </template>
      </div>
    </div>

    <div style="flex:1;"></div>

    {{-- Navigation --}}
    <div style="margin-top:32px;padding-bottom:16px;">
      <form id="onboarding-form" method="POST" action="{{ route('onboarding.save') }}" style="display:none;">
        @csrf
        <input type="hidden" name="year" id="form-year">
        <template x-for="s in skills">
          <input type="hidden" name="skills[]" :value="s">
        </template>
        <template x-for="i in interests">
          <input type="hidden" name="interests[]" :value="i">
        </template>
      </form>

      <button type="button" class="btn-primary" :disabled="!canProceed()"
              @click="next()">
        <span x-text="step < 2 ? 'Continue →' : 'Show My Projects 🚀'"></span>
      </button>

      <button type="button" x-show="step > 0"
              style="width:100%;padding:12px;background:none;border:none;color:#64748b;font-size:14px;cursor:pointer;margin-top:8px;font-family:var(--font-main);"
              @click="step--">
        ← Go back
      </button>
    </div>

  </div>
</div>

@push('scripts')
<script>
function onboarding() {
  return {
    step: 0,
    year: null,
    skills: [],
    interests: [],
    years: ['1st Year', '2nd Year', '3rd Year'],
    titles: ['Which year are you?', 'What skills do you have?', 'What interests you most?'],
    subtitles: [
      'We\'ll show projects matched to your year',
      'Even basic skills count — be honest',
      'Pick as many as you like'
    ],
    allSkills: ['HTML/CSS','JavaScript','Python','C','C++','Java','React','Node.js','SQL','Arduino','Git'],
    allInterests: ['Web Development','Machine Learning','IoT','Mobile Apps','Game Development','Cybersecurity','Data Analytics','Automation','UI/UX Design'],

    init() {},

    toggleArr(arr, val) {
      const idx = arr.indexOf(val);
      if (idx >= 0) arr.splice(idx, 1);
      else arr.push(val);
      // Re-render constellation when skills change
      if (arr === this.skills) {
        this.$nextTick(() => {
          if (typeof renderConstellation !== 'undefined') {
            renderConstellation('constellation-canvas', this.skills);
          }
        });
      }
    },

    canProceed() {
      if (this.step === 0) return this.year !== null;
      if (this.step === 1) return this.skills.length > 0;
      if (this.step === 2) return this.interests.length > 0;
      return false;
    },

    next() {
      if (!this.canProceed()) return;
      if (this.step < 2) {
        this.step++;
        if (this.step === 1) {
          this.$nextTick(() => renderConstellation('constellation-canvas', this.skills));
        }
      } else {
        this.submit();
      }
    },

    submit() {
      document.getElementById('form-year').value = this.year;
      // Rebuild hidden fields dynamically
      const form = document.getElementById('onboarding-form');
      // Remove old skills/interests inputs
      form.querySelectorAll('[name="skills[]"],[name="interests[]"]').forEach(el => el.remove());
      this.skills.forEach(s => {
        const inp = document.createElement('input');
        inp.type = 'hidden'; inp.name = 'skills[]'; inp.value = s;
        form.appendChild(inp);
      });
      this.interests.forEach(i => {
        const inp = document.createElement('input');
        inp.type = 'hidden'; inp.name = 'interests[]'; inp.value = i;
        form.appendChild(inp);
      });
      form.submit();
    }
  };
}
</script>
@endpush
@endsection
