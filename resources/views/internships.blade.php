@extends('layouts.app')
@section('title', 'Internships')

@section('content')
<div x-data="internshipsApp({{ json_encode($internships) }})">

  {{-- Sticky header --}}
  <div class="sticky-header" style="padding:16px 16px 0;">
    <div style="padding:8px 0 4px;">
      <div style="display:flex;align-items:baseline;gap:8px;">
        <div class="section-header">Internships</div>
        <span style="font-size:13px;color:#64748b;font-weight:400;" x-text="filtered().length + ' listings'"></span>
      </div>
    </div>
    <div style="font-size:12px;color:#64748b;margin-bottom:12px;">Realistic opportunities for tier-3 diploma students</div>

    {{-- Type filter --}}
    <div style="display:flex;gap:8px;overflow-x:auto;padding-bottom:12px;scrollbar-width:none;">
      <template x-for="t in types" :key="t">
        <button class="filter-pill" :class="activeType === t ? 'active' : ''"
                @click="activeType = t" type="button" style="font-size:12px;">
          <span x-text="({All:'🔍',  'Certificate Only':'📜', 'Small Stipend':'💰', Volunteer:'🤝'}[t] || '🔍') + ' ' + (t === 'All' ? 'All Types' : t)"></span>
        </button>
      </template>
    </div>
    <div style="height:1px;background:var(--color-border);margin-left:-16px;margin-right:-16px;"></div>
  </div>

  {{-- Info banner --}}
  <div class="info-banner info-banner-indigo" style="margin:12px 16px;">
    💡 All listings are realistic for tier-3 diploma students. No application fees. Most give a certificate.
  </div>

  {{-- Internship cards --}}
  <div style="padding:0 16px 12px;display:flex;flex-direction:column;gap:12px;">
    <template x-if="filtered().length === 0">
      <div style="text-align:center;padding:60px 20px;color:#64748b;">
        <div style="font-size:48px;margin-bottom:12px;" class="animate-float">📋</div>
        <div style="font-size:15px;font-weight:600;">No internships match this filter</div>
      </div>
    </template>

    <template x-for="item in filtered()" :key="item.id">
      <div class="card card-clickable" style="padding:0;" @click="selected = item">
        <div style="padding:14px 16px;">
          {{-- Top row --}}
          <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:10px;margin-bottom:10px;">
            <div style="flex:1;">
              <div style="font-size:15px;font-weight:600;margin-bottom:4px;line-height:1.3;" x-text="item.title"></div>
              <div style="font-size:13px;color:#64748b;display:flex;align-items:center;gap:6px;">
                <span x-text="orgIcon(item.orgType)"></span>
                <span x-text="item.orgName"></span>
              </div>
            </div>
            <div style="text-align:right;flex-shrink:0;">
              <template x-if="item.stipendAmount > 0">
                <div style="font-size:14px;font-weight:700;color:#16a34a;">₹<span x-text="item.stipendAmount"></span>/mo</div>
              </template>
              <template x-if="!item.stipendAmount || item.stipendAmount === 0">
                <div style="font-size:12px;color:#64748b;">Unpaid</div>
              </template>
              <div style="font-size:11px;color:#64748b;margin-top:2px;" x-text="item.duration"></div>
            </div>
          </div>

          {{-- Badges --}}
          <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:10px;">
            <span class="badge" :class="{'Certificate Only':'stipend-cert','Small Stipend':'stipend-stipend','Volunteer':'stipend-volunteer'}[item.stipendType]" x-text="item.stipendType"></span>
            <span class="badge" :style="item.remote ? 'background:rgba(108,99,255,.12);color:#6366f1;border:1px solid rgba(99,102,241,.25)' : 'background:rgba(100,116,139,.1);color:#94a3b8;border:1px solid rgba(148,163,184,.20)'">
              <span x-text="item.remote ? '🌐 Remote' : '📍 On-site'"></span>
            </span>
            <template x-if="item.tags.includes('Free to apply')">
              <span class="badge" style="background:rgba(34,197,94,.12);color:#22c55e;border:1px solid rgba(34,197,94,.25);">✅ Free to apply</span>
            </template>
          </div>

          {{-- Skills --}}
          <div style="display:flex;flex-wrap:wrap;gap:4px;">
            <template x-for="s in item.skillsNeeded" :key="s">
              <span class="badge badge-skill-dim" style="font-size:10px;" x-text="s"></span>
            </template>
          </div>
        </div>
      </div>
    </template>
  </div>

  {{-- Detail Modal --}}
  <div class="modal-overlay" x-show="selected !== null" x-cloak style="display:none;" @click.self="selected = null">
    <div class="modal-sheet" x-show="selected !== null">
      <div class="modal-handle"><div class="modal-handle-bar"></div></div>

      <template x-if="selected">
        <div style="padding:16px 20px 32px;">
          <div style="margin-bottom:16px;">
            <div style="font-size:20px;font-weight:700;margin-bottom:6px;" x-text="selected.title"></div>
            <div style="font-size:14px;color:#94a3b8;margin-bottom:12px;">
              <span x-text="orgIcon(selected.orgType)"></span>
              <span x-text="' ' + selected.orgName + ' · ' + selected.orgType"></span>
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:6px;">
              <span class="badge" :class="{'Certificate Only':'stipend-cert','Small Stipend':'stipend-stipend','Volunteer':'stipend-volunteer'}[selected.stipendType]" x-text="selected.stipendType"></span>
              <template x-if="selected.stipendAmount > 0">
                <span class="badge" style="background:rgba(34,197,94,.12);color:#22c55e;border:1px solid rgba(34,197,94,.25);">₹<span x-text="selected.stipendAmount"></span>/month</span>
              </template>
              <span class="badge" style="background:rgba(100,116,139,.1);color:#94a3b8;border:1px solid rgba(100,116,139,.2);">
                ⏱ <span x-text="selected.duration"></span>
              </span>
            </div>
          </div>

          {{-- Tags --}}
          <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:20px;">
            <template x-for="t in selected.tags" :key="t">
              <span class="badge" style="background:rgba(108,99,255,.1);color:#6c63ff;border:1px solid rgba(108,99,255,.2);" x-text="t"></span>
            </template>
            <span class="badge" :style="selected.remote ? 'background:rgba(108,99,255,.12);color:#6366f1;border:1px solid rgba(99,102,241,.25)' : 'background:rgba(100,116,139,.1);color:#64748b;border:1px solid rgba(148,163,184,.2)'">
              <span x-text="selected.remote ? '🌐 Remote' : '📍 On-site'"></span>
            </span>
          </div>

          {{-- Skills Needed --}}
          <div style="margin-bottom:20px;">
            <div style="font-size:12px;color:#64748b;margin-bottom:8px;font-weight:600;text-transform:uppercase;letter-spacing:1px;">Skills Needed</div>
            <div style="display:flex;flex-wrap:wrap;gap:6px;">
              <template x-for="s in selected.skillsNeeded" :key="s">
                <span class="badge" style="background:rgba(100,116,139,.1);color:#94a3b8;border:1px solid rgba(100,116,139,.2);" x-text="s"></span>
              </template>
            </div>
          </div>

          {{-- How to Apply --}}
          <div style="margin-bottom:24px;">
            <div style="font-size:12px;color:#64748b;margin-bottom:8px;font-weight:600;text-transform:uppercase;letter-spacing:1px;">📋 How to Apply</div>
            <div style="font-size:14px;line-height:1.8;color:#374151;background:#f8faff;border-radius:12px;padding:12px 14px;border:1.5px solid #e0e7ff;" x-text="selected.howToApply"></div>
          </div>

          <button type="button" class="btn-ghost" @click="selected = null">Close</button>
        </div>
      </template>
    </div>
  </div>

</div>

@push('scripts')
<script>
function internshipsApp(internships) {
  return {
    internships,
    activeType: 'All',
    selected: null,
    types: ['All','Certificate Only','Small Stipend','Volunteer'],

    filtered() {
      return this.internships.filter(i => this.activeType === 'All' || i.stipendType === this.activeType);
    },

    orgIcon(type) {
      const icons = {
        'Local Small Business':'🏪','NGO':'🤝','Faculty Research':'🔬','College Project':'🏫',
        'Government':'🏛️','Online Training Platform':'💻','Local Startup':'🚀',
        'Government e-Governance':'🇮🇳','Remote Startup':'🌐','Community Makerspace':'🔧',
        'Local Business':'🏢','Open Source Program':'⭐','State Government':'🏛️','Small Business':'💼',
      };
      return icons[type] || '🏢';
    }
  };
}
</script>
@endpush

<style>[x-cloak]{display:none!important;}</style>
@endsection
