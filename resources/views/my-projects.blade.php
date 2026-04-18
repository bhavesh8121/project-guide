@extends('layouts.app')
@section('title', 'My Projects')

@section('content')
@php $totalCompleted = count($completed); @endphp

<div x-data="myProjectsApp({{ json_encode($started) }}, {{ json_encode($completed) }}, {{ json_encode($stats) }}, {{ json_encode($myProjects) }})">

  @if($totalCompleted >= 3)
    <div data-confetti></div>
  @endif

  <div style="padding:16px 16px 0;">
    <h1 class="section-header" style="padding:8px 0 16px;">My Projects</h1>
  </div>

  {{-- Stats card --}}
  <div style="margin:0 16px 20px;background:var(--color-card);border-radius:16px;border:1.5px solid var(--color-border);overflow:hidden;box-shadow:var(--shadow-sm);">
    <div style="padding:14px 16px;">
      <div style="font-size:13px;font-weight:600;color:#94a3b8;margin-bottom:12px;">Completed by difficulty</div>
      <div style="display:flex;gap:12px;">
        <div style="text-align:center;flex:1;">
          <div class="stat-num" style="color:#16a34a;">{{ $stats['Normal'] }}</div>
          <div class="stat-label">Normal</div>
        </div>
        <div style="text-align:center;flex:1;">
          <div class="stat-num" style="color:#7c3aed;">{{ $stats['Good'] }}</div>
          <div class="stat-label">Good</div>
        </div>
        <div style="text-align:center;flex:1;">
          <div class="stat-num" style="color:#ea580c;">{{ $stats['Stretch'] }}</div>
          <div class="stat-label">Stretch</div>
        </div>
      </div>
    </div>

    {{-- Bar chart (CSS) --}}
    @php $maxVal = max(1, $stats['Normal'], $stats['Good'], $stats['Stretch']); @endphp
    <div style="padding:12px 16px 16px;display:flex;align-items:flex-end;gap:8px;height:80px;">
      @foreach([['Normal','#16a34a'], ['Good','#7c3aed'], ['Stretch','#ea580c']] as [$label, $color])
        @php $pct = ($stats[$label] / $maxVal) * 100; @endphp
        <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:4px;height:100%;justify-content:flex-end;">
          <div style="width:100%;border-radius:6px 6px 0 0;background:{{ $color }};opacity:.7;height:{{ max(4, $pct) }}%;transition:height .5s ease;"></div>
        </div>
      @endforeach
    </div>
  </div>

  {{-- Milestone banner --}}
  @if($totalCompleted >= 3)
  <div style="margin:0 16px 20px;padding:14px 16px;border-radius:16px;background:linear-gradient(135deg,rgba(99,102,241,.10),rgba(168,85,247,.10));border:1.5px solid rgba(99,102,241,.25);box-shadow:var(--shadow-sm);">
    <div style="font-size:22px;margin-bottom:4px;">🎉</div>
    <div style="font-size:15px;font-weight:700;color:var(--color-primary);margin-bottom:4px;">Amazing! {{ $totalCompleted }} projects completed</div>
    <div style="font-size:13px;color:#94a3b8;">You're building a real portfolio. Keep going — each project makes the next interview conversation easier.</div>
  </div>
  @endif

  {{-- Projects list --}}
  <div style="padding:0 16px;">
    @if(count($started) === 0 && count($completed) === 0)
      <div style="text-align:center;padding:60px 20px;color:#64748b;">
        <div style="font-size:48px;margin-bottom:12px;" class="animate-float">📋</div>
        <div style="font-size:15px;font-weight:600;margin-bottom:6px;">No projects yet</div>
        <div style="font-size:13px;">Head to the Feed tab and start one!</div>
        <a href="{{ route('feed') }}" style="display:inline-block;margin-top:16px;padding:12px 24px;background:linear-gradient(135deg,#6366f1,#a855f7);color:#fff;border-radius:12px;text-decoration:none;font-weight:600;font-size:14px;">Browse Projects →</a>
      </div>
    @else
      {{-- In Progress --}}
      <div style="margin-bottom:24px;">
        <div style="font-size:14px;font-weight:700;color:#94a3b8;margin-bottom:12px;display:flex;align-items:center;gap:8px;">
          <span>🟡</span>
          <span>In Progress</span>
          <span style="background:rgba(99,102,241,.10);color:#6366f1;padding:1px 8px;border-radius:999px;font-size:12px;">{{ count($started) }}</span>
        </div>
        @if(count($started) === 0)
          <div style="text-align:center;padding:16px;color:#64748b;font-size:13px;background:#f8faff;border-radius:12px;border:1.5px solid #e0e7ff;">No projects in progress</div>
        @else
          <div style="display:flex;flex-direction:column;gap:10px;">
            @foreach($started as $p)
            <div class="card" style="padding:14px 16px;cursor:pointer;" @click="openModal({{ json_encode($p) }})">
              <div style="display:flex;align-items:center;gap:10px;">
                <span style="font-size:22px;">🟡</span>
                <div style="flex:1;">
                  <div style="font-size:14px;font-weight:600;margin-bottom:3px;">{{ $p['title'] }}</div>
                  <div style="display:flex;gap:6px;align-items:center;">
                    <span class="badge badge-{{ strtolower($p['difficulty']) }}" style="font-size:10px;">{{ $p['difficulty'] }}</span>
                    <span style="font-size:11px;color:#64748b;">⏱ {{ $p['duration'] }}</span>
                  </div>
                </div>
                <form action="{{ route('projects.status', $p['id']) }}" method="POST" @click.stop>
                  @csrf
                  <input type="hidden" name="status" value="completed">
                  <button type="submit" style="background:rgba(22,163,74,.12);color:#16a34a;font-size:12px;font-weight:700;cursor:pointer;border-radius:8px;border:none;box-shadow:0 2px 8px rgba(22,163,74,.15);padding:6px 12px;font-family:var(--font-main);">Done ✓</button>
                </form>
              </div>
            </div>
            @endforeach
          </div>
        @endif
      </div>

      {{-- Completed --}}
      <div style="margin-bottom:24px;">
        <div style="font-size:14px;font-weight:700;color:#94a3b8;margin-bottom:12px;display:flex;align-items:center;gap:8px;">
          <span>✅</span>
          <span>Completed</span>
          <span style="background:rgba(99,102,241,.10);color:#6366f1;padding:1px 8px;border-radius:999px;font-size:12px;">{{ count($completed) }}</span>
        </div>
        @if(count($completed) === 0)
          <div style="text-align:center;padding:16px;color:#64748b;font-size:13px;background:#f8faff;border-radius:12px;border:1.5px solid #e0e7ff;">Complete your first project and it appears here</div>
        @else
          <div style="display:flex;flex-direction:column;gap:10px;">
            @foreach($completed as $p)
            <div class="card" style="padding:14px 16px;cursor:pointer;opacity:.7;" @click="openModal({{ json_encode($p) }})">
              <div style="display:flex;align-items:center;gap:10px;">
                <span style="font-size:22px;">✅</span>
                <div style="flex:1;">
                  <div style="font-size:14px;font-weight:600;margin-bottom:3px;">{{ $p['title'] }}</div>
                  <div style="display:flex;gap:6px;align-items:center;">
                    <span class="badge badge-{{ strtolower($p['difficulty']) }}" style="font-size:10px;">{{ $p['difficulty'] }}</span>
                    <span style="font-size:11px;color:#64748b;">⏱ {{ $p['duration'] }}</span>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        @endif
      </div>
    @endif
  </div>

  {{-- Detail Modal --}}
  <div class="modal-overlay" x-show="selectedProject !== null" x-cloak style="display:none;" @click.self="selectedProject = null">
    <div class="modal-sheet" x-show="selectedProject !== null">
      <div class="modal-handle"><div class="modal-handle-bar"></div></div>
      <template x-if="selectedProject">
        <div style="padding:16px 20px 32px;">
          <div style="font-size:18px;font-weight:700;margin-bottom:8px;" x-text="selectedProject.title"></div>
          <div style="display:flex;gap:6px;margin-bottom:16px;">
            <span class="badge" :class="'badge-'+selectedProject.difficulty.toLowerCase()" x-text="selectedProject.difficulty"></span>
            <span class="badge" style="background:rgba(100,116,139,.15);color:#94a3b8;border:1px solid rgba(100,116,139,.3);">⏱ <span x-text="selectedProject.duration"></span></span>
          </div>
          <p style="font-size:14px;line-height:1.7;color:var(--color-text);margin-bottom:20px;" x-text="selectedProject.why"></p>

          <div style="display:flex;gap:10px;">
            <template x-if="myProjects[selectedProject.id] === 'started'">
              <form :action="'/projects/' + selectedProject.id + '/status'" method="POST" style="flex:2;">
                @csrf
                <input type="hidden" name="status" value="completed">
                <button type="submit" class="btn-success">✅ Mark Complete</button>
              </form>
            </template>
            <template x-if="myProjects[selectedProject.id] === 'completed'">
              <div style="flex:1;padding:14px;border-radius:12px;background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.3);color:#22c55e;font-weight:700;font-size:15px;text-align:center;">✅ Completed!</div>
            </template>
          </div>

          <button type="button" class="btn-ghost" style="margin-top:10px;" @click="selectedProject = null">Close</button>
        </div>
      </template>
    </div>
  </div>

</div>

@push('scripts')
<script>
function myProjectsApp(started, completed, stats, myProjects) {
  return { started, completed, stats, myProjects, selectedProject: null,
           openModal(p) { this.selectedProject = p; } };
}
</script>
@endpush

<style>[x-cloak]{display:none!important;}</style>
@endsection
