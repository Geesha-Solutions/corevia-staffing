// Page Loader
(function(){
  // inject SVG gradient def
  const svg = document.querySelector('.loader-ring svg');
  if(svg){
    const defs = document.createElementNS('http://www.w3.org/2000/svg','defs');
    defs.innerHTML = '<linearGradient id="loaderGrad" x1="0%" y1="0%" x2="100%" y2="100%"><stop offset="0%" stop-color="#e63946"/><stop offset="100%" stop-color="#f4a261"/></linearGradient>';
    svg.prepend(defs);
  }
  const pct = document.getElementById('loader-pct');
  let p = 0;
  const iv = setInterval(()=>{
    p += Math.random()*18;
    if(p>=100){ p=100; clearInterval(iv); }
    if(pct) pct.textContent = Math.floor(p)+'%';
  }, 160);
  window.addEventListener('load', ()=>{
    p = 100;
    if(pct) pct.textContent = '100%';
    setTimeout(()=>{ document.getElementById('loader').classList.add('hide'); }, 600);
  });
})();

// Hero Canvas Particles
(function(){
  const canvas = document.getElementById('hero-canvas');
  if(!canvas) return;
  const ctx = canvas.getContext('2d');
  let W, H, particles = [];
  function resize(){ W = canvas.width = window.innerWidth; H = canvas.height = canvas.parentElement.offsetHeight||window.innerHeight; }
  resize();
  window.addEventListener('resize', resize);
  for(let i=0;i<80;i++) particles.push({x:Math.random()*W,y:Math.random()*H,r:Math.random()*2+.5,vx:(Math.random()-.5)*.4,vy:(Math.random()-.5)*.4,o:Math.random()*.6+.2});
  function draw(){
    ctx.clearRect(0,0,W,H);
    particles.forEach(p=>{
      p.x+=p.vx; p.y+=p.vy;
      if(p.x<0)p.x=W; if(p.x>W)p.x=0;
      if(p.y<0)p.y=H; if(p.y>H)p.y=0;
      ctx.beginPath();
      ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
      ctx.fillStyle=`rgba(255,255,255,${p.o})`;
      ctx.fill();
    });
    particles.forEach((a,i)=>{
      particles.slice(i+1).forEach(b=>{
        const d=Math.hypot(a.x-b.x,a.y-b.y);
        if(d<120){ctx.beginPath();ctx.moveTo(a.x,a.y);ctx.lineTo(b.x,b.y);ctx.strokeStyle=`rgba(255,255,255,${.15*(1-d/120)})`;ctx.lineWidth=.6;ctx.stroke();}
      });
    });
    requestAnimationFrame(draw);
  }
  draw();
})();

// Typed Text
(function(){
  const el = document.getElementById('typed-text');
  if(!el) return;
  const words = ['Dream Career','Perfect Role','Next Opportunity','Ideal Job'];
  let wi=0,ci=0,deleting=false;
  function type(){
    const word = words[wi];
    el.textContent = deleting ? word.slice(0,ci--) : word.slice(0,ci++);
    if(!deleting && ci>word.length){deleting=true;setTimeout(type,1400);return;}
    if(deleting && ci<0){deleting=false;wi=(wi+1)%words.length;setTimeout(type,400);return;}
    setTimeout(type, deleting?60:100);
  }
  setTimeout(type, 1000);
})();

// Navbar scroll
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 50);
});

// Hamburger
const hamburger = document.getElementById('hamburger');
const navLinks = document.querySelector('.nav-links');
hamburger && hamburger.addEventListener('click', () => {
  navLinks.classList.toggle('open');
});

// Scroll reveal
const observer = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.classList.add('visible');
    }
  });
}, { threshold: 0.1 });

document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => observer.observe(el));

// Counter animation
function animateCounter(el) {
  const target = parseInt(el.getAttribute('data-target'));
  const duration = 2000;
  const step = target / (duration / 16);
  let current = 0;
  const timer = setInterval(() => {
    current += step;
    if (current >= target) {
      current = target;
      clearInterval(timer);
    }
    el.textContent = Math.floor(current).toLocaleString();
  }, 16);
}

const counterObserver = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.querySelectorAll('[data-target]').forEach(animateCounter);
      counterObserver.unobserve(e.target);
    }
  });
}, { threshold: 0.5 });

document.querySelectorAll('.hero-stats, .stats-row').forEach(el => counterObserver.observe(el));

// File Drop Zone
(function(){
  const drop = document.getElementById('fileDrop');
  if(!drop) return;
  const input = drop.querySelector('input[type=file]');
  const ui = drop.querySelector('.file-drop-ui');
  const chosen = document.getElementById('fileChosen');
  const nameEl = document.getElementById('fileName');
  const removeBtn = document.getElementById('fileRemove');

  function showFile(file){
    if(!file) return;
    nameEl.textContent = file.name;
    ui.style.display = 'none';
    chosen.style.display = 'flex';
    drop.style.borderStyle = 'solid';
    drop.style.borderColor = 'var(--primary)';
  }

  input.addEventListener('change', () => showFile(input.files[0]));

  drop.addEventListener('dragover', e => { e.preventDefault(); drop.classList.add('drag-over'); });
  drop.addEventListener('dragleave', () => drop.classList.remove('drag-over'));
  drop.addEventListener('drop', e => {
    e.preventDefault();
    drop.classList.remove('drag-over');
    const file = e.dataTransfer.files[0];
    if(file){ input.files = e.dataTransfer.files; showFile(file); }
  });

  removeBtn && removeBtn.addEventListener('click', e => {
    e.stopPropagation();
    input.value = '';
    chosen.style.display = 'none';
    ui.style.display = '';
    drop.style.borderStyle = 'dashed';
    drop.style.borderColor = '#d1d9e6';
  });
})();

// Cover Letter Char Counter
(function(){
  const ta = document.getElementById('cover_letter');
  const ct = document.getElementById('charCount');
  if(!ta || !ct) return;
  ta.addEventListener('input', () => {
    const len = ta.value.length;
    ct.textContent = len;
    ct.style.color = len > 900 ? 'var(--accent)' : 'var(--gray)';
  });
})();
