/* ── Confetti Burst ──────────────────────────────────────────────────────────── */
function triggerConfetti() {
  const colors = ['#6366f1','#a855f7','#06b6d4','#f97316','#22c55e','#f59e0b'];
  for (let i = 0; i < 40; i++) {
    const el = document.createElement('div');
    el.className = 'confetti-piece';
    el.style.cssText = `
      left: ${Math.random() * 100}vw;
      top: 0;
      background: ${colors[Math.floor(Math.random() * colors.length)]};
      animation-delay: ${Math.random() * 0.8}s;
      animation-duration: ${2 + Math.random() * 2}s;
      width: ${4 + Math.random() * 8}px;
      height: ${4 + Math.random() * 8}px;
      border-radius: ${Math.random() > 0.5 ? '50%' : '2px'};
    `;
    document.body.appendChild(el);
    setTimeout(() => el.remove(), 4000);
  }
}

/* ── Skill Constellation ─────────────────────────────────────────────────────── */
function renderConstellation(containerId, selectedSkills) {
  const container = document.getElementById(containerId);
  if (!container) return;
  container.innerHTML = '';

  const allSkills = ['HTML/CSS','JavaScript','Python','C','C++','Java','React','Node.js','SQL','Arduino','Git'];
  const positions = [
    [15,20],[40,10],[65,15],[85,25],[10,55],[30,45],[55,40],[80,50],[20,75],[50,70],[75,80]
  ];

  // Draw SVG lines
  const svg = document.createElementNS('http://www.w3.org/2000/svg','svg');
  svg.setAttribute('width','100%'); svg.setAttribute('height','100%');
  svg.style.cssText = 'position:absolute;top:0;left:0;';

  const selected = allSkills.filter(s => selectedSkills.includes(s));
  for (let i = 0; i < selected.length - 1; i++) {
    const ai = allSkills.indexOf(selected[i]);
    const bi = allSkills.indexOf(selected[i+1]);
    if (ai < 0 || bi < 0) continue;
    const [ax,ay] = positions[ai];
    const [bx,by] = positions[bi];
    const line = document.createElementNS('http://www.w3.org/2000/svg','line');
    line.setAttribute('x1',ax+'%'); line.setAttribute('y1',ay+'%');
    line.setAttribute('x2',bx+'%'); line.setAttribute('y2',by+'%');
    line.setAttribute('stroke','rgba(99,102,241,0.25)'); line.setAttribute('stroke-width','1.5');
    svg.appendChild(line);
  }
  container.appendChild(svg);

  // Draw nodes
  allSkills.forEach((skill, i) => {
    const [x, y] = positions[i];
    const isSelected = selectedSkills.includes(skill);
    const node = document.createElement('div');
    node.className = 'constellation-node ' + (isSelected ? 'active' : 'inactive');
    node.style.cssText = `left:${x}%;top:${y}%;transform:translate(-50%,-50%);` +
      (isSelected ? 'width:10px;height:10px;' : '');
    node.title = skill;
    container.appendChild(node);

    if (isSelected) {
      const label = document.createElement('div');
      label.textContent = skill;
      label.style.cssText = `position:absolute;left:${x}%;top:${y + 8}%;transform:translateX(-50%);
        font-size:9px;color:#6366f1;font-weight:600;white-space:nowrap;pointer-events:none;`;
      container.appendChild(label);
    }
  });
}

/* ── Auto-init ───────────────────────────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
  // Confetti if milestone reached
  if (document.querySelector('[data-confetti]')) {
    setTimeout(triggerConfetti, 300);
  }

  // Constellation
  const constellData = document.getElementById('constellation-data');
  if (constellData) {
    const skills = JSON.parse(constellData.dataset.skills || '[]');
    renderConstellation('constellation-canvas', skills);
  }
});

/* ── Feed client-side filter (Alpine-free fallback) ──────────────────────────── */
// This is handled by Alpine.js directly in the template
