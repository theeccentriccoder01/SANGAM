// Debounce
function debounce(func, wait) {
  let timeout;
  return function executedFunction(...args) {
    const later = () => {
      clearTimeout(timeout);
      func(...args);
    };
    clearTimeout(timeout);
    timeout = setTimeout(later, wait);
  };
}

const filterDefs = [
  {key:"all", icon:"🔎", label:"All"},
  {key:"tech", icon:"💻", label:"Tech"},
  {key:"design", icon:"🎨", label:"Design"},
  {key:"finance", icon:"💼", label:"Finance"},
  {key:"consulting", icon:"🧠", label:"Consulting"},
  {key:"core", icon:"🏭", label:"Core Engg"},
  {key:"management", icon:"📈", label:"Management"}
];

/**
 * Images: we point to local /images/*.jpg.
 * Download the URLs given below and save them with these filenames.
 */
const students = [
  { key:"aisha", type:["tech"], name:"Aisha Verma", meta:"B.Tech CSE • 2025",
    about:"Offered Software Engineer at Microsoft after two interview loops. Active in coding contests; mentors juniors on clean architecture.",
    photo:"/images/aisha.jpg",
    skills:[{name:"DSA",lvl:88},{name:"System Design",lvl:75},{name:"React",lvl:82},{name:"Node.js",lvl:78},{name:"Azure",lvl:70},{name:"SQL",lvl:72}],
    company:{name:"Microsoft", role:"Software Engineer", ctc:"₹28 LPA", location:"Hyderabad", offerId:"MSFT-SE-2025-AV", joining:"July 2025"} },

  { key:"rohan", type:["tech"], name:"Rohan Mehta", meta:"B.Tech CSE • 2025",
    about:"Selected for Google Search infra team. Built a distributed crawler as a capstone; led the programming club.",
    photo:"/images/rohan.jpg",
    skills:[{name:"C++",lvl:90},{name:"Go",lvl:76},{name:"Kubernetes",lvl:80},{name:"GCP",lvl:74},{name:"Algorithms",lvl:92},{name:"Systems",lvl:86}],
    company:{name:"Google", role:"SWE", ctc:"₹35 LPA", location:"Bengaluru", offerId:"GOOG-SWE-2025-RM", joining:"June 2025"} },

  { key:"priya", type:["finance","management"], name:"Priya Sharma", meta:"MBA • 2025",
    about:"Hired by Deloitte as Business Analyst. Interned with a retail giant; specialized in dashboarding and forecasting.",
    photo:"/images/priya.jpg",
    skills:[{name:"SQL",lvl:72},{name:"Power BI",lvl:84},{name:"Excel",lvl:88},{name:"Consulting",lvl:80},{name:"Storytelling",lvl:78},{name:"Stats",lvl:70}],
    company:{name:"Deloitte", role:"Business Analyst", ctc:"₹14 LPA", location:"Gurugram", offerId:"DTT-BA-2025-PS", joining:"August 2025"} },

  { key:"kabir", type:["core"], name:"Kabir Singh", meta:"B.Tech Mechanical • 2025",
    about:"Placed at Tata Motors as GET. Built a SAE BAJA vehicle; interest in manufacturing and NVH testing.",
    photo:"/images/kabir.jpg",
    skills:[{name:"AutoCAD",lvl:86},{name:"Manufacturing",lvl:79},{name:"Six Sigma",lvl:73},{name:"Mechanics",lvl:84},{name:"MATLAB",lvl:64}],
    company:{name:"Tata Motors", role:"GET", ctc:"₹8 LPA", location:"Pune", offerId:"TML-GET-25-KS", joining:"July 2025"} },

  { key:"neha", type:["tech","design"], name:"Neha Gupta", meta:"B.Des • 2025",
    about:"UX Designer at Adobe. Portfolio features enterprise workflows and design systems; won campus designathon.",
    photo:"/images/neha.jpg",
    skills:[{name:"Figma",lvl:90},{name:"User Research",lvl:82},{name:"Prototyping",lvl:86},{name:"Visual Design",lvl:88},{name:"HTML/CSS",lvl:70}],
    company:{name:"Adobe", role:"UX Designer", ctc:"₹18 LPA", location:"Bengaluru", offerId:"ADBE-UX-25-NG", joining:"June 2025"} },

  { key:"arjun", type:["finance"], name:"Arjun Rao", meta:"B.Com (H) • 2025",
    about:"Joined Goldman Sachs as Analyst. Final-year thesis on credit risk; captained the finance club mock-trading team.",
    photo:"/images/arjun.jpg",
    skills:[{name:"Modeling",lvl:85},{name:"Excel",lvl:92},{name:"Python",lvl:68},{name:"Risk",lvl:76},{name:"Accounting",lvl:80}],
    company:{name:"Goldman Sachs", role:"Analyst", ctc:"₹22 LPA", location:"Bengaluru", offerId:"GS-ANL-25-AR", joining:"July 2025"} },

  { key:"isha", type:["tech"], name:"Isha Kapoor", meta:"B.Tech IT • 2025",
    about:"Offer from Amazon for SDE. Revamped e-commerce backend in internship; AWS certified.",
    photo:"/images/isha.jpg",
    skills:[{name:"Java",lvl:88},{name:"Spring",lvl:82},{name:"AWS",lvl:78},{name:"Microservices",lvl:80},{name:"DSA",lvl:85}],
    company:{name:"Amazon", role:"SDE I", ctc:"₹30 LPA", location:"Hyderabad", offerId:"AMZN-SDE1-25-IK", joining:"July 2025"} },

  { key:"samir", type:["consulting"], name:"Samir Khan", meta:"MBA • 2025",
    about:"Hired by KPMG in Strategy & Ops. Led a campus consulting case team to national finals.",
    photo:"/images/samir.jpg",
    skills:[{name:"Strategy",lvl:84},{name:"Excel",lvl:88},{name:"PowerPoint",lvl:90},{name:"SQL",lvl:60},{name:"Finance",lvl:72}],
    company:{name:"KPMG", role:"Associate Consultant", ctc:"₹16 LPA", location:"Mumbai", offerId:"KPMG-AC-25-SK", joining:"August 2025"} },

  { key:"riya", type:["design"], name:"Riya Nair", meta:"B.Des • 2025",
    about:"Product Designer at Swiggy. Strong HCI research; improved task success by 28% in study.",
    photo:"/images/riya.jpg",
    skills:[{name:"UX Research",lvl:86},{name:"Interaction",lvl:82},{name:"Figma",lvl:90},{name:"Prototyping",lvl:85},{name:"CSS",lvl:68}],
    company:{name:"Swiggy", role:"Product Designer", ctc:"₹17 LPA", location:"Bengaluru", offerId:"SWGY-PD-25-RN", joining:"June 2025"} },

  { key:"deep", type:["tech"], name:"Deep Patel", meta:"B.Tech CSE • 2025",
    about:"Placed at Atlassian as Frontend Engineer. Maintainer of a popular open-source React lib.",
    photo:"/images/deep.jpg",
    skills:[{name:"React",lvl:92},{name:"TypeScript",lvl:88},{name:"Redux",lvl:80},{name:"Accessibility",lvl:78},{name:"Testing",lvl:74}],
    company:{name:"Atlassian", role:"Frontend Engineer", ctc:"₹24 LPA", location:"Bengaluru", offerId:"ATLN-FE-25-DP", joining:"July 2025"} },

  { key:"meera", type:["management"], name:"Meera Joshi", meta:"MBA • 2025",
    about:"Operations Manager offer from Flipkart. Six-sigma green belt; handled last-mile pilot in internship.",
    photo:"/images/meera.jpg",
    skills:[{name:"Ops",lvl:86},{name:"Supply Chain",lvl:80},{name:"Excel",lvl:88},{name:"SQL",lvl:66},{name:"Leadership",lvl:82}],
    company:{name:"Flipkart", role:"Operations Manager", ctc:"₹15 LPA", location:"Bengaluru", offerId:"FK-OPS-25-MJ", joining:"August 2025"} },

  { key:"naman", type:["core"], name:"Naman Bhat", meta:"B.Tech ECE • 2025",
    about:"Qualcomm RTL Engineer offer. Designed FPGA-based SDR; top of embedded cohort.",
    photo:"/images/naman.jpg",
    skills:[{name:"Verilog",lvl:88},{name:"VLSI",lvl:82},{name:"C",lvl:78},{name:"DSP",lvl:70},{name:"Python",lvl:64}],
    company:{name:"Qualcomm", role:"RTL Engineer", ctc:"₹21 LPA", location:"Hyderabad", offerId:"QCOM-RTL-25-NB", joining:"July 2025"} },

  { key:"tanya", type:["finance"], name:"Tanya D’Souza", meta:"BBA • 2025",
    about:"J.P. Morgan offer in Markets Ops. Cleared NISM and Bloomberg Market Concepts.",
    photo:"/images/tanya.jpg",
    skills:[{name:"Ops",lvl:84},{name:"Excel",lvl:90},{name:"VBA",lvl:68},{name:"Analytics",lvl:72},{name:"Compliance",lvl:70}],
    company:{name:"J.P. Morgan", role:"Markets Ops Analyst", ctc:"₹12 LPA", location:"Mumbai", offerId:"JPM-MO-25-TD", joining:"July 2025"} }
];

let selectedFilter="all", searchTerm="", selectedKey=students[0].key;
const isTouch='ontouchstart' in window || navigator.maxTouchPoints>0;

function validateStudentData(student) {
  const required = ['key', 'name', 'meta', 'company'];
  return required.every(field => student[field]);
}
const validStudents = students.filter(validateStudentData);
if (validStudents.length !== students.length) {
  console.warn(`${students.length - validStudents.length} invalid student records found`);
}

function renderFilters(){
  const col=document.getElementById('filter-column'); col.innerHTML='';
  filterDefs.forEach(f=>{
    const b=document.createElement('button');
    b.className='filter-btn'+(selectedFilter===f.key?' active':'');
    b.innerHTML=f.icon; 
    b.title=f.label;
    b.setAttribute('aria-label', f.label);
    b.setAttribute('aria-pressed', selectedFilter===f.key);
    b.onclick=()=>{selectedFilter=f.key; renderFilters(); renderStudentList();};
    b.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); this.click(); }
    });
    col.appendChild(b);
  });
}

let hideTimer, showTimer;
function renderStudentList(){
  const list=document.getElementById('student-list'); 
  if (!list) return;
  list.innerHTML='';
  
  const filtered=validStudents.filter(s=>{
    const t = selectedFilter==='all' || s.type.includes(selectedFilter);
    const hay=(s.name+' '+s.meta+' '+s.company.name+' '+s.company.role+' '+s.skills.map(x=>x.name).join(' ')).toLowerCase();
    const m = !searchTerm || hay.includes(searchTerm);
    return t && m;
  });

  if (filtered.length === 0) {
    list.innerHTML = '<div style="text-align:center;padding:20px;color:#999;">No students found</div>';
    return;
  }
  
  filtered.forEach(s=>{
    const el=document.createElement('div');
    el.className='student-item'+(s.key===selectedKey?' active':'');
    el.innerHTML=`
      <div class="student-thumb"><img src="${s.photo}" alt="${s.name}" onerror="this.src='/images/default-female.jpg'"/></div>
      <div class="student-details">
        <h5>${s.name}</h5>
        <div class="company">${s.company.name}</div>
        <div class="role">${s.company.role}</div>
      </div>
    `;
    el.onclick=()=>selectStudent(s.key);
    if(!isTouch){
      el.addEventListener('mouseenter', e=>{
        clearTimeout(hideTimer);
        showTimer=setTimeout(()=>{ showPopup(e,s); },120);
      });
      el.addEventListener('mousemove', movePopup);
      el.addEventListener('mouseleave', ()=>{
        clearTimeout(showTimer);
        hideTimer=setTimeout(()=>popup.style.display='none',80);
      });
    }
    list.appendChild(el);
  });
  initStudentTilt();
}

const popup=document.getElementById('hover-popup');
function initials(name){return name.split(' ').map(w=>w[0]).slice(0,2).join('').toUpperCase();}
function showPopup(evt,s){
  const pills=s.skills.slice(0,4).map(sk=><span class="pp-pill">${sk.name}</span>).join('');
  popup.innerHTML=`
    <div class="row"><span class="co-logo">${initials(s.company.name)}</span>
      <div><div class="pp-title">${s.name}</div><div class="pp-meta">${s.meta}</div></div>
    </div>
    <div class="pp-meta"><b>${s.company.name}</b> • ${s.company.role} • ${s.company.location}</div>
    <div class="pp-meta" style="margin-top:4px;">CTC: <b>${s.company.ctc}</b></div>
    <div class="pp-pills">${pills}</div>`;
  popup.style.display='block'; movePopup(evt);
}
function movePopup(evt){
  const pad=14, rect=popup.getBoundingClientRect();
  let left=evt.clientX+pad, top=evt.clientY+pad;
  if(left+rect.width>innerWidth) left=evt.clientX-rect.width-pad;
  if(top+rect.height>innerHeight) top=evt.clientY-rect.height-pad;
  popup.style.left=left+'px'; popup.style.top=top+'px';
}

function selectStudent(key){
  const s=validStudents.find(x=>x.key===key);
  if (!s) return;
  selectedKey=s.key;

  const nameEl = document.getElementById('current-name');
  const metaEl = document.getElementById('current-meta');
  const aboutEl = document.getElementById('current-about');
  const photoEl = document.getElementById('current-photo');

  if (nameEl) nameEl.textContent = s.name;
  if (metaEl) metaEl.textContent = s.meta;
  if (aboutEl) aboutEl.textContent = s.about;
  if (photoEl) {
    photoEl.classList.remove('photo-glow');
    photoEl.style.backgroundImage = url('${s.photo}');
  }

  renderStudentList();
  renderCards(s);

  const ctcValue = parseFloat((s.company.ctc.match(/([\d.]+)/)||[0,0])[1]);
  if(ctcValue >= 20) { 
    if (photoEl) photoEl.classList.add('photo-glow'); 
    rupeeRain(); 
  }
}

function renderCards(s){
  const c=document.getElementById('cards-section');
  const rings = s.skills.map(sk=>`
    <div class="ring">
      <div class="circle" data-target="${sk.lvl}" style="--p:0"><div class="val">0%</div></div>
      <div class="name">${sk.name}</div>
    </div>`).join('');
  c.innerHTML = `
    <article class="info-card ec-card skill-card" tabindex="0" aria-label="Skills card.">
      <div class="card-head"><div class="head-icon">🧰</div><div class="title">Skills</div></div>
      <div class="divider"></div>
      <div class="ring-grid">${rings}</div>
    </article>

    <article class="info-card ec-card company-card" tabindex="0" aria-label="Company offer card.">
      <div class="card-head"><div class="head-icon">🏢</div><div class="title">Company & Offer</div></div>
      <div class="divider"></div>
      <div>
        <div class="row"><span class="co-logo">${initials(s.company.name)}</span>
          <span class="desc"><b>${s.company.name}</b> • ${s.company.role}</span></div>
        <div class="desc" style="margin-top:8px;"><span class="muted">Location:</span> <b>${s.company.location}</b></div>
        <div class="desc" style="margin-top:6px;"><span class="muted">CTC:</span> <b>${s.company.ctc}</b></div>
        ${s.company.offerId?<div class="desc" style="margin-top:6px;"><span class="muted">Offer ID:</span> <b>${s.company.offerId}</b></div>:''}
        ${s.company.joining?<div class="desc" style="margin-top:6px;"><span class="muted">Joining:</span> <b>${s.company.joining}</b></div>:''}
        <a class="btn" href="#" id="downloadBtn"><span>Download Profile PDF</span></a>
      </div>
    </article>`;
  setTimeout(animateRings, 50);
  document.getElementById('downloadBtn').addEventListener('click', e=>{e.preventDefault();generateProfilePDF();});
  initCardTilt();
}

function animateRings(){
  document.querySelectorAll('.circle').forEach((el,idx)=>{
    const target=+el.dataset.target||0;
    const label=el.querySelector('.val');
    const t0=performance.now(), dur=900+idx*60;
    (function step(now){
      const p=Math.min(1,(now-t0)/dur);
      const val=Math.round(target*p);
      el.style.setProperty('--p', val);
      label.textContent=val+'%';
      if(p<1) requestAnimationFrame(step);
    })(t0);
  });
}

function rupeeRain(){
  const layer=document.getElementById('celebrate'); layer.innerHTML='';
  for(let i=0;i<50;i++){
    const d=document.createElement('div'); d.className='rupee'; d.textContent='₹';
    d.style.left=(5+Math.random()*90)+'vw';
    d.style.top=(-5+Math.random()*5)+'vh';
    d.style.fontSize=(18+Math.random()*14)+'px';
    d.style.color= i%3===0?'#ffbf00':(i%3===1?'#4e9aff':'#21c26f');
    d.style.animationDelay=(Math.random()*0.4)+'s';
    layer.appendChild(d);
  }
  setTimeout(()=>{layer.innerHTML='';},2200);
}

const searchBtn=document.getElementById('search-btn');
const searchBar=document.getElementById('search-bar');
const searchInput=document.getElementById('search-input');
const debouncedSearch = debounce(function(value) {
  searchTerm = value.trim().toLowerCase();
  renderStudentList();
}, 300);

if (searchBtn) {
  searchBtn.onclick=()=>{searchBtn.style.display="none";searchBar.classList.add("active");setTimeout(()=>searchInput.focus(),60);};
}
if (searchInput) {
  searchInput.onblur=()=>{searchBar.classList.remove("active");searchBtn.style.display="flex";};
  searchInput.oninput=function(){debouncedSearch(this.value);};
  searchInput.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') this.blur();
  });
}

window.addEventListener('scroll', ()=>popup.style.display='none', true);
window.addEventListener('resize', ()=>popup.style.display='none');
document.addEventListener('mouseleave', ()=>popup.style.display='none');

function initStudentTilt(){
  const cards=document.querySelectorAll('.student-item');
  cards.forEach(card=>{
    if(card._tiltBound) return;
    card._tiltBound=true;
    const maxTilt=10;
    function handleMove(e){
      const rect=card.getBoundingClientRect();
      const x=(e.clientX-rect.left)/rect.width;
      const y=(e.clientY-rect.top)/rect.height;
  const tiltX = ((y - 0.5) * maxTilt - 1);
  const tiltY = ((x - 0.5) * maxTilt);
  card.classList.add('tilt-active');
  card.style.transform = `rotateX(${tiltX.toFixed(2)}deg) rotateY(${tiltY.toFixed(2)}deg) translateZ(6px)`;
    }
    function reset(){
      card.classList.remove('tilt-active');
      card.style.transform='translateZ(0)';
    }
    card.addEventListener('mousemove', handleMove);
    card.addEventListener('mouseleave', reset);
    card.addEventListener('blur', reset);
  });
}

function initCardTilt(){
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const cards = document.querySelectorAll('.ec-card');
  cards.forEach(card => {
    if (card._tiltBound) return; card._tiltBound = true;
    const max = 10; const damp = 0.12;
    let rafId = 0, rx = 0, ry = 0, tx = 0, ty = 0;

    function animate(){
      rx += (tx - rx) * damp;
      ry += (ty - ry) * damp;
  card.style.transform = `rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg)`;
      if (Math.abs(tx - rx) > 0.01 || Math.abs(ty - ry) > 0.01) rafId = requestAnimationFrame(animate);
      else rafId = 0;
    }

    function onMove(e){
      const rect = card.getBoundingClientRect();
      const clientX = e.clientX ?? (e.touches && e.touches[0] && e.touches[0].clientX) ?? 0;
      const clientY = e.clientY ?? (e.touches && e.touches[0] && e.touches[0].clientY) ?? 0;
      const x = (clientX - rect.left) / rect.width;
      const y = (clientY - rect.top) / rect.height;
      ty = (x - 0.5) * max;
      tx = (0.5 - y) * max;
      card.classList.add('tilt-active');
      if (!rafId) rafId = requestAnimationFrame(animate);
    }
    function onLeave(){ tx = 0; ty = 0; if (!rafId) rafId = requestAnimationFrame(animate); card.classList.remove('tilt-active'); }
    function onBlur(){ card.style.transform = 'none'; rx = ry = tx = ty = 0; if (rafId) cancelAnimationFrame(rafId); rafId = 0; card.classList.remove('tilt-active'); }

    card.addEventListener('mousemove', onMove);
    card.addEventListener('mouseleave', onLeave);
    card.addEventListener('blur', onBlur);
    card.addEventListener('pointermove', (e)=>{ if(e.pointerType!=='mouse') onMove(e); });
    card.addEventListener('pointerleave', (e)=>{ if(e.pointerType!=='mouse') onLeave(); });
    card.addEventListener('touchmove', onMove, { passive:true });
    card.addEventListener('touchend', onLeave);
  });
}

async function generateProfilePDF(){
  const s = validStudents.find(x=>x.key===selectedKey);
  if(!s){ window.print(); return; }
  if(!(window.jspdf && window.jspdf.jsPDF)){
    try { await loadJsPDF(); } catch(e){ console.warn('jsPDF load failed',e); window.print(); return; }
  }
  try {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    let y=20;
    doc.setFontSize(20); doc.setTextColor(30,40,60); doc.text(s.name,14,y); y+=10;
    doc.setFontSize(12); doc.setTextColor(70,80,105); doc.text(s.meta,14,y); y+=10;
    doc.setDrawColor(210,210,210); doc.line(14,y,196,y); y+=8;
    doc.setFontSize(15); doc.setTextColor(40,55,120); doc.text('Company & Offer',14,y); y+=10;
    doc.setFontSize(12); doc.setTextColor(30,40,60);
    const lines = [
      `Company: ${s.company.name}`,
      `Role: ${s.company.role}`,
      `CTC: ${s.company.ctc}`,
      `Location: ${s.company.location}`,
      s.company.offerId ? `Offer ID: ${s.company.offerId}` : null,
      s.company.joining ? `Joining: ${s.company.joining}` : null
    ].filter(Boolean);
    lines.forEach(line => { doc.text(line, 14, y); y += 7; });
    y += 5; doc.setFontSize(15); doc.setTextColor(40, 55, 120); doc.text('Skills', 14, y); y += 9; doc.setFontSize(12); doc.setTextColor(30, 40, 60);
    s.skills.forEach(sk => { doc.text(`${sk.name}: ${sk.lvl}%`, 14, y); y += 6; if (y > 270) { doc.addPage(); y = 20; } });
    const fname = `${s.name.replace(/[^a-z0-9]+/gi, '_')}_profile.pdf`;
    doc.save(fname);
  } catch(err){ console.warn('PDF failed',err); window.print(); }
}
function loadJsPDF(){
  return new Promise((resolve,reject)=>{
    const script=document.createElement('script');
    script.src='https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js';
    script.onload=()=>resolve();
    script.onerror=()=>reject(new Error('Failed jsPDF load'));
    document.head.appendChild(script);
  });
}

/* Init */
(function init(){
  renderFilters();
  renderStudentList();
  selectStudent(selectedKey);
})();