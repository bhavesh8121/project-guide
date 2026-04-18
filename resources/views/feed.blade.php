@extends('layouts.app')
@section('title', 'Project Feed')

@section('content')
@php
  $tagIcons = [
    'Builds in 1 weekend'       => '⚡',
    'Can show in portfolio'     => '✨',
    'Asked in campus interviews'=> '🎯',
    'Good for final year project'=> '🏆',
  ];
  $diffColors = ['Normal' => '#16a34a', 'Good' => '#7c3aed', 'Stretch' => '#ea580c'];
  $diffEmoji  = ['Normal' => '🟢', 'Good' => '🟣', 'Stretch' => '🔴'];
@endphp

<div x-data="feedApp({{ json_encode($projects) }}, {{ json_encode($myProjects) }}, {{ json_encode($profile) }})">

  {{-- Sticky header --}}
  <div class="sticky-header" style="padding:16px 16px 0;">
    <div style="display:flex;align-items:center;padding:8px 0 12px;">
      <h1 class="section-header">Project Feed</h1>
      <span style="font-size:13px;color:#64748b;font-weight:400;margin-left:8px;" x-text="filtered().length + ' matches'"></span>
    </div>

    {{-- Search --}}
    <div style="position:relative;margin-bottom:12px;">
      <span style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#64748b;font-size:16px;">🔍</span>
      <input class="search-bar" placeholder="Search projects, skills, interests..."
             x-model="search" type="text" id="feed-search"/>
    </div>

    {{-- Filter pills --}}
    <div style="display:flex;gap:8px;overflow-x:auto;padding-bottom:12px;scrollbar-width:none;">
      <template x-for="f in filters" :key="f">
        <button class="filter-pill" :class="activeFilter === f ? 'active' : ''"
                @click="activeFilter = f" type="button">
          <span x-text="(f==='Normal'?'🟢 ':f==='Good'?'🟣 ':f==='Stretch'?'🔴 ':'🌐 ') + (f==='All'?'All':'') + (f!=='All'?f:'')"></span>
        </button>
      </template>
    </div>
    <div style="height:1px;background:#e0e7ff;margin-left:-16px;margin-right:-16px;"></div>
  </div>

  {{-- 3rd year nudge --}}
  @if($profile['year'] === 3 && count(array_filter($myProjects, fn($v) => $v === 'completed')) === 0)
  <div class="info-banner info-banner-orange" style="margin:12px 16px;">
    <div style="font-size:13px;color:#ea580c;font-weight:700;margin-bottom:2px;">⏰ Placements are coming</div>
    <div style="font-size:12px;color:#64748b;">Start with any Normal project this week — momentum matters more than perfection.</div>
  </div>
  @endif

  {{-- Project feed --}}
  <div style="padding:12px 16px;display:flex;flex-direction:column;gap:12px;">
    <template x-if="filtered().length === 0">
      <div style="text-align:center;padding:60px 20px;color:#64748b;">
        <div style="font-size:48px;margin-bottom:12px;" class="animate-float">🔭</div>
        <div style="font-size:15px;font-weight:600;margin-bottom:6px;">No matches found</div>
        <div style="font-size:13px;">Try a different search or clear filters.</div>
      </div>
    </template>

    <template x-for="project in filtered()" :key="project.id">
      <div class="card card-clickable animate-fadeInUp"
           style="padding:0;"
           :style="{
             opacity: myProjects[project.id] === 'completed' ? 0.5 : 1,
             borderLeft: '3px solid ' + {'Normal':'#22c55e','Good':'#a855f7','Stretch':'#f97316'}[project.difficulty]
           }"
           @click="openModal(project)">

        <div style="padding:14px 16px;">
          {{-- Top row --}}
          <div style="display:flex;align-items:flex-start;gap:10px;margin-bottom:10px;">
            {{-- Difficulty icon --}}
            <div class="diff-icon"
                 :class="'diff-icon-' + project.difficulty.toLowerCase()">
              <span x-text="{'Normal':'🟢','Good':'🟣','Stretch':'🔴'}[project.difficulty]"></span>
            </div>

            <div style="flex:1;">
              <div style="font-size:15px;font-weight:600;line-height:1.3;margin-bottom:4px;" x-text="project.title"></div>
              <div style="display:flex;flex-wrap:wrap;gap:5px;">
                <span class="badge" :class="'badge-'+project.difficulty.toLowerCase()" style="font-size:10px;" x-text="project.difficulty"></span>
                <span style="font-size:10px;color:#64748b;padding:2px 6px;">⏱ <span x-text="project.duration"></span></span>
                <template x-if="project.year.length < 3">
                  <span style="font-size:10px;color:#64748b;padding:2px 6px;">Year <span x-text="project.year.join('/')"></span></span>
                </template>
              </div>
            </div>

            <template x-if="myProjects[project.id] === 'started'"><span style="font-size:18px;">🟡</span></template>
            <template x-if="myProjects[project.id] === 'completed'"><span style="font-size:18px;">✅</span></template>
          </div>

          {{-- Tags --}}
          <template x-if="project.tags.length > 0 || project.placementRelevant">
            <div style="display:flex;flex-wrap:wrap;gap:5px;margin-bottom:8px;">
              <template x-if="project.placementRelevant">
                <span class="badge tag-interview" style="font-size:10px;">🎯 Interview ready</span>
              </template>
              <template x-for="tag in project.tags.slice(0,2)" :key="tag">
                <span style="padding:2px 8px;border-radius:999px;font-size:10px;background:rgba(99,102,241,.07);color:#6366f1;border:1px solid rgba(99,102,241,.18);">
                  <span x-text="({'Builds in 1 weekend':'⚡','Can show in portfolio':'✨','Asked in campus interviews':'🎯','Good for final year project':'🏆'}[tag]||'') + ' ' + tag"></span>
                </span>
              </template>
            </div>
          </template>

          {{-- Skills --}}
          <div style="display:flex;flex-wrap:wrap;gap:4px;">
            <template x-for="s in project.skillsRequired.slice(0,4)" :key="s">
              <span class="badge" :class="profile.skills && profile.skills.includes(s) ? 'badge-skill' : 'badge-skill-dim'" style="font-size:10px;" x-text="s"></span>
            </template>
          </div>

          {{-- RAM warning --}}
          <template x-if="!project.lowEndLaptop">
            <div style="margin-top:8px;font-size:10px;color:#f97316;">⚠️ Needs 8GB RAM — check before starting</div>
          </template>
        </div>
      </div>
    </template>
  </div>

  {{-- 1st year banner --}}
  @if($profile['year'] === 1)
  <div class="info-banner info-banner-green" style="margin:0 16px 16px;">
    <div style="font-size:12px;color:#16a34a;font-weight:600;">
      💡 <strong>Note for 1st year students:</strong> No prior experience needed for Normal projects — just a laptop and internet
    </div>
  </div>
  @endif

  {{-- Detail Modal --}}
  <div class="modal-overlay" x-show="selectedProject !== null" x-cloak
       style="display:none;"
       @click.self="selectedProject = null">
    <div class="modal-sheet" x-show="selectedProject !== null">
      <div class="modal-handle"><div class="modal-handle-bar"></div></div>

      <template x-if="selectedProject">
        <div style="padding:16px 20px 32px;">
          {{-- Modal header --}}
          <div style="display:flex;gap:14px;align-items:flex-start;margin-bottom:16px;">
            <div class="diff-icon diff-icon-lg"
                 :class="'diff-icon-' + selectedProject.difficulty.toLowerCase()">
              <span x-text="{'Normal':'🟢','Good':'🟣','Stretch':'🔴'}[selectedProject.difficulty]"></span>
            </div>
            <div style="flex:1;">
              <div style="font-size:18px;font-weight:700;line-height:1.3;margin-bottom:6px;" x-text="selectedProject.title"></div>
              <div style="display:flex;flex-wrap:wrap;gap:6px;">
                <span class="badge" :class="'badge-'+selectedProject.difficulty.toLowerCase()" x-text="selectedProject.difficulty"></span>
                <span class="badge" style="background:rgba(100,116,139,.15);color:#94a3b8;border:1px solid rgba(100,116,139,.3);">
                  ⏱ <span x-text="selectedProject.duration"></span>
                </span>
                <template x-if="!selectedProject.lowEndLaptop">
                  <span class="badge" style="background:rgba(249,115,22,.15);color:#f97316;border:1px solid rgba(249,115,22,.3);font-size:10px;">⚠️ 8GB RAM needed</span>
                </template>
              </div>
            </div>
          </div>

          {{-- Tags --}}
          <template x-if="selectedProject.tags.length > 0 || selectedProject.placementRelevant">
            <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:16px;">
              <template x-for="tag in selectedProject.tags" :key="tag">
                <span class="badge" :class="{'Builds in 1 weekend':'tag-weekend','Can show in portfolio':'tag-portfolio','Asked in campus interviews':'tag-interview','Good for final year project':'tag-finalyear'}[tag]" style="font-size:10px;">
                  <span x-text="({'Builds in 1 weekend':'⚡ ','Can show in portfolio':'✨ ','Asked in campus interviews':'🎯 ','Good for final year project':'🏆 '}[tag]||'')+tag"></span>
                </span>
              </template>
              <template x-if="selectedProject.placementRelevant">
                <span class="badge tag-interview" style="font-size:10px;">🎯 Interview ready</span>
              </template>
            </div>
          </template>

          {{-- WHY --}}
          <div class="modal-section">
            <div class="modal-section-header">
              <span style="font-size:18px;">💡</span>
              <span class="modal-section-label">WHY</span>
            </div>
            <p style="font-size:14px;line-height:1.7;color:var(--color-text);" x-text="selectedProject.why"></p>
          </div>

          {{-- WHAT --}}
          <div class="modal-section">
            <div class="modal-section-header">
              <span style="font-size:18px;">🔨</span>
              <span class="modal-section-label">WHAT</span>
            </div>
            <p style="font-size:14px;line-height:1.7;color:var(--color-text);" x-text="selectedProject.what"></p>
          </div>

          {{-- HOW --}}
          <div class="modal-section">
            <div class="modal-section-header">
              <span style="font-size:18px;">👣</span>
              <span class="modal-section-label">HOW — First 3 Steps</span>
            </div>
            <div style="display:flex;flex-direction:column;gap:10px;">
              <template x-for="(step, i) in selectedProject.how" :key="i">
                <div style="display:flex;gap:12px;align-items:flex-start;">
                  <div class="step-num"
                       :style="'background:' + {'Normal':'rgba(22,163,74,.12)','Good':'rgba(124,58,237,.12)','Stretch':'rgba(234,88,12,.12)'}[selectedProject.difficulty] + ';color:' + {'Normal':'#16a34a','Good':'#7c3aed','Stretch':'#ea580c'}[selectedProject.difficulty]">
                    <span x-text="i+1"></span>
                  </div>
                  <p style="font-size:13px;line-height:1.7;color:#374151;" x-text="step"></p>
                </div>
              </template>
            </div>
          </div>

          {{-- WHERE --}}
          <div class="modal-section">
            <div class="modal-section-header">
              <span style="font-size:18px;">📚</span>
              <span class="modal-section-label">WHERE — Free Resources Only</span>
            </div>
            <div style="display:flex;flex-direction:column;gap:8px;">
              <template x-for="(res, i) in selectedProject.where" :key="i">
                <a :href="res.link" target="_blank" rel="noopener noreferrer" class="resource-link">
                  <span style="font-size:16px;" x-text="res.link.includes('youtube') ? '▶️' : '🔗'"></span>
                  <span x-text="res.name"></span>
                  <span style="margin-left:auto;font-size:12px;opacity:.6;">↗</span>
                </a>
              </template>
            </div>
          </div>

          {{-- Meta --}}
          <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;">
            <div class="meta-box">
              <div style="font-size:10px;color:#64748b;margin-bottom:4px;">🛠️ Tools</div>
              <div style="font-size:12px;color:var(--color-text);" x-text="selectedProject.toolsNeeded"></div>
            </div>
            <div class="meta-box">
              <div style="font-size:10px;color:#64748b;margin-bottom:4px;">💻 Low-end OK?</div>
              <div style="font-size:12px;" x-text="selectedProject.lowEndLaptop ? '✅ Yes' : '❌ Needs 8GB RAM'"></div>
            </div>
            <div class="meta-box">
              <div style="font-size:10px;color:#64748b;margin-bottom:4px;">👥 Team?</div>
              <div style="font-size:12px;" x-text="selectedProject.teamProject ? '👥 Team/Solo' : '👤 Solo'"></div>
            </div>
          </div>

          {{-- Skills you will learn --}}
          <template x-if="selectedProject.skillsYouWillLearn && selectedProject.skillsYouWillLearn.length > 0">
            <div style="margin-bottom:20px;">
              <div style="font-size:12px;color:#64748b;margin-bottom:8px;">🧠 You will learn</div>
              <div style="display:flex;flex-wrap:wrap;gap:6px;">
                <template x-for="s in selectedProject.skillsYouWillLearn" :key="s">
                  <span class="learn-tag" x-text="s"></span>
                </template>
              </div>
            </div>
          </template>

          {{-- Action buttons --}}
          <div style="display:flex;gap:10px;padding-bottom:8px;">
            <template x-if="!myProjects[selectedProject.id]">
              <form :action="'/projects/' + selectedProject.id + '/status'" method="POST" style="flex:1;">
                @csrf
                <input type="hidden" name="status" value="started">
                <button type="submit" class="btn-primary" style="background:linear-gradient(135deg,#6366f1,#a855f7);">🚀 Start This Project</button>
              </form>
            </template>

            <template x-if="myProjects[selectedProject.id] === 'started'">
              <div style="display:flex;gap:10px;flex:1;">
                <form :action="'/projects/' + selectedProject.id + '/status'" method="POST" style="flex:2;">
                  @csrf
                  <input type="hidden" name="status" value="completed">
                  <button type="submit" class="btn-success">✅ Mark Complete</button>
                </form>
                <form :action="'/projects/' + selectedProject.id + '/status'" method="POST" style="flex:1;">
                  @csrf
                  <input type="hidden" name="status" value="remove">
                  <button type="submit" class="btn-ghost">Remove</button>
                </form>
              </div>
            </template>

            <template x-if="myProjects[selectedProject.id] === 'completed'">
              <div style="flex:1;padding:14px;border-radius:12px;background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.3);color:#22c55e;font-weight:700;font-size:15px;text-align:center;">
                ✅ Completed!
              </div>
            </template>
          </div>

          <button type="button" class="btn-ghost" style="margin-top:8px;" @click="selectedProject = null">Close</button>
        </div>
      </template>
    </div>
  </div>

</div>

@push('scripts')
<script>
function feedApp(projects, myProjects, profile) {
  return {
    projects,
    myProjects,
    profile,
    search: '',
    activeFilter: 'All',
    selectedProject: null,
    filters: ['All','Normal','Good','Stretch'],

    filtered() {
      let list = this.projects.filter(p => {
        if (this.activeFilter !== 'All' && p.difficulty !== this.activeFilter) return false;
        if (!this.search.trim()) return true;
        const q = this.search.toLowerCase();
        return p.title.toLowerCase().includes(q)
          || p.interests.some(i => i.toLowerCase().includes(q))
          || p.skillsRequired.some(s => s.toLowerCase().includes(q));
      });
      return list;
    },

    openModal(project) {
      this.selectedProject = project;
    }
  };
}
</script>
@endpush

<style>
[x-cloak] { display: none !important; }
</style>
@endsection
