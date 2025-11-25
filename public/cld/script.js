// Copied calendar logic from cld/script.js into Laravel public assets so the Blade view can reference it.
(function(){
  // Dynamically push the calendar below any fixed/sticky top header(s)
  function computeTopOverlayOffset() {
    // Look for common header/topbar elements that might be fixed or sticky
    const candidates = document.querySelectorAll('header, .header, .header-nav, .social-header, nav, .topbar, .navbar, [data-app-header]');
    let maxBottom = 0;
    candidates.forEach(el => {
      const cs = window.getComputedStyle(el);
      const pos = cs.position;
      if (pos === 'fixed' || pos === 'sticky') {
        const rect = el.getBoundingClientRect();
        // Consider elements pinned near the top
        if (rect.height > 0 && rect.bottom > 0 && rect.top < 140) {
          maxBottom = Math.max(maxBottom, Math.ceil(rect.bottom));
        }
      }
    });
    return maxBottom;
  }

  function applyCalendarHeaderOffset() {
    const app = document.querySelector('.calendar-app');
    if (!app) return;
    const offset = computeTopOverlayOffset();
    const finalOffset = offset > 0 ? offset + 8 : 0; // Add small breathing space
    app.style.setProperty('--header-offset', finalOffset + 'px');
    // Inline padding fallback in case CSS var is overridden elsewhere
    app.style.paddingTop = finalOffset + 'px';
  }

  // Initial apply after DOM ready and a short layout settle
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
      applyCalendarHeaderOffset();
      setTimeout(applyCalendarHeaderOffset, 120);
      setTimeout(applyCalendarHeaderOffset, 300);
    });
  } else {
    applyCalendarHeaderOffset();
    setTimeout(applyCalendarHeaderOffset, 120);
    setTimeout(applyCalendarHeaderOffset, 300);
  }

  // Re-apply on resize/orientation changes
  window.addEventListener('resize', applyCalendarHeaderOffset);
  window.addEventListener('orientationchange', applyCalendarHeaderOffset);

  // Observe header size changes if supported
  if ('ResizeObserver' in window) {
    const observer = new ResizeObserver(applyCalendarHeaderOffset);
    document.querySelectorAll('header, .header, .header-nav, .social-header, nav, .topbar, .navbar, [data-app-header]')
      .forEach(el => observer.observe(el));
  }

  const monthTitle = document.getElementById('monthTitle');
  const calendarGrid = document.getElementById('calendarGrid');
  const prevBtn = document.getElementById('prev');
  const nextBtn = document.getElementById('next');
  const todayBtn = document.getElementById('today');
  const upcomingList = document.getElementById('upcomingList');
  const todayListEl = document.getElementById('todayList');
  const seeAllBtn = document.getElementById('seeAllToday');
  const searchInput = document.getElementById('search');
  const toggleBtn = document.getElementById('toggleTheme');
  const legendPills = Array.from(document.querySelectorAll('.legend-pill'));
  // Keep a measured height of upcoming list when collapsed
  let upcomingCollapsedHeight = null;

  let view = { year: new Date().getFullYear(), month: new Date().getMonth() };
  // In-memory events map: { 'YYYY-MM-DD': [ {id,title,cat,time} ] }
  let events = {};
  let currentFetchController = null;
  let selectedDate = null;
  let upcomingAnchor = null;
  let activeFilters = new Set();

  // Legend pills: single-select behavior
  legendPills.forEach(pill => {
    pill.addEventListener('click', () => {
      const cat = Array.from(pill.classList).find(c => ['work','study','personal','sport','other'].includes(c));
      if (!cat) return;
      const isAlreadyActive = activeFilters.size === 1 && activeFilters.has(cat);
      // Clear all active state
      activeFilters.clear();
      legendPills.forEach(p => p.classList.remove('active'));
      // If the clicked pill was already the only active one, toggle off (show all)
      if (!isAlreadyActive) {
        activeFilters.add(cat);
        pill.classList.add('active');
      }
      // Re-fetch events for the current view with the new filter
      fetchEventsForCurrentView();
      renderToday();
      renderUpcoming();
    });
  });

  function formatISO(dateObj){
    const y = dateObj.getFullYear();
    const m = String(dateObj.getMonth()+1).padStart(2,'0');
    const d = String(dateObj.getDate()).padStart(2,'0');
    return `${y}-${m}-${d}`;
  }

  function computeGridRange(){
    const first = new Date(view.year, view.month, 1);
    const last = new Date(view.year, view.month+1, 0);
    const startDay = first.getDay();
    const daysInMonth = last.getDate();
    const totalCells = Math.ceil((startDay + daysInMonth) / 7) * 7;
    const gridStart = new Date(view.year, view.month, 1 - startDay);
    const gridEnd = new Date(gridStart.getFullYear(), gridStart.getMonth(), gridStart.getDate() + totalCells - 1);
    return { from: formatISO(gridStart), to: formatISO(gridEnd) };
  }

  function populateEventsMap(list){
    const map = {};
    list.forEach(e => {
      const iso = e.date; // server provides YYYY-MM-DD
      const item = {
        id: e.id,
        title: e.title,
        cat: e.category || 'other',
        time: (e.time || '').toString().slice(0,5) // HH:MM
      };
      if(!map[iso]) map[iso] = [];
      map[iso].push(item);
    });
    return map;
  }

  async function fetchEventsForCurrentView(){
    try{
      const { from, to } = computeGridRange();
      // Abort previous in-flight request
      if(currentFetchController){ currentFetchController.abort(); }
      currentFetchController = new AbortController();
      const params = new URLSearchParams({ from, to });
      // Optional: if exactly one category filter is active, we could fetch only that
      if(activeFilters.size === 1){ params.set('category', Array.from(activeFilters)[0]); }
      const res = await fetch(`/calendar/events?${params.toString()}`, { signal: currentFetchController.signal });
      if(!res.ok){ throw new Error(`HTTP ${res.status}`); }
      const data = await res.json();
      if(data && data.ok && Array.isArray(data.events)){
        events = populateEventsMap(data.events);
        render();
      } else {
        renderUpcoming();
        renderToday();
      }
    } catch(err){
      if(err && err.name === 'AbortError'){ return; }
      // Soft-fail: keep whatever is currently rendered
      // Optionally, you could surface a small toast/error here
      // console.error('Failed to load events:', err);
    }
  }

  // Removed localStorage seeding; events are fetched from the server

  function render(){
    calendarGrid.innerHTML='';
    const first=new Date(view.year,view.month,1);
    const last=new Date(view.year,view.month+1,0);
    const startDay=first.getDay();
    const daysInMonth=last.getDate();
    monthTitle.textContent=first.toLocaleString(undefined,{month:'long',year:'numeric'});
    const prevLast=new Date(view.year,view.month,0).getDate();
    const totalCells=Math.ceil((startDay+daysInMonth)/7)*7;
  for(let i=0;i<totalCells;i++){
      const cell=document.createElement('div'); cell.className='day';
      let dayNum,cellDate,other=false;
      if(i<startDay){ dayNum=prevLast-(startDay-1-i); other=true; cellDate=new Date(view.year,view.month-1,dayNum); cell.classList.add('other-month'); }
      else if(i>=startDay+daysInMonth){ dayNum=i-(startDay+daysInMonth)+1; other=true; cellDate=new Date(view.year,view.month+1,dayNum); cell.classList.add('other-month'); }
      else { dayNum=i-startDay+1; cellDate=new Date(view.year,view.month,dayNum); }
  const y=cellDate.getFullYear(); const m=cellDate.getMonth()+1; const d=cellDate.getDate(); const iso=`${y}-${String(m).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
      const isToday=(()=>{ const n=new Date(); return n.getFullYear()===cellDate.getFullYear()&&n.getMonth()===cellDate.getMonth()&&n.getDate()===cellDate.getDate(); })();
      if(isToday){ cell.classList.add('is-today'); cell.innerHTML=`<div class="date-num"><span class=\"today-badge\">${dayNum}</span></div>`; }
      else { cell.classList.remove('is-today'); cell.innerHTML=`<div class="date-num">${dayNum}</div>`; }
  const dayEvents=events[iso]||[];
  // tag the cell so event delegation can find its date
  cell.dataset.iso = iso;
  cell.classList.add('hoverable');
      if(dayEvents.length===0){ const p=document.createElement('div'); p.className='no-events'; p.textContent='No events'; cell.appendChild(p); }
      else { const p=document.createElement('div'); p.className='event-count'; p.textContent=`${dayEvents.length} event${dayEvents.length>1?'s':''}`; cell.appendChild(p); }
  // direct hover handlers (primary)
  cell.addEventListener('mouseenter',(ev)=>{ showDayPopover(ev.currentTarget,iso); });
  cell.addEventListener('mouseleave',()=>{ scheduleHidePopover(); });
      cell.addEventListener('click',()=>{ selectedDate=iso; upcomingAnchor=iso; const parts=iso.split('-').map(s=>parseInt(s,10)); view.year=parts[0]; view.month=parts[1]-1; render(); });
      if(selectedDate===iso){ cell.classList.add('selected'); } else { cell.classList.remove('selected'); }
      calendarGrid.appendChild(cell);
    }
    renderUpcoming(); renderToday();
  }

  let popoverEl=null; let popoverHideTimeout=null; let pointerInsideCalendar=true;
  function ensurePopover(){
    if(popoverEl) return popoverEl;
    popoverEl=document.createElement('div');
    popoverEl.className='day-popover';
    document.body.appendChild(popoverEl);
    popoverEl.addEventListener('mouseenter',()=>{
      pointerInsideCalendar = true;
      if(popoverHideTimeout){ clearTimeout(popoverHideTimeout); popoverHideTimeout=null; }
    });
    popoverEl.addEventListener('mouseleave',()=>{ pointerInsideCalendar = false; scheduleHidePopover(); });
    popoverEl.addEventListener('mousemove',()=>{ if(popoverHideTimeout){ clearTimeout(popoverHideTimeout); popoverHideTimeout=null; } });
    return popoverEl;
  }
  function showDayPopover(cellEl,iso){ if(popoverHideTimeout){ clearTimeout(popoverHideTimeout); popoverHideTimeout=null; } const pop=ensurePopover(); pop.innerHTML=''; const title=document.createElement('div'); title.className='pop-title'; title.textContent=`${iso}`; pop.appendChild(title); const dayEvents=events[iso]||[]; if(dayEvents.length===0){ const empty=document.createElement('div'); empty.className='pop-empty'; empty.textContent='No events'; pop.appendChild(empty); } else { dayEvents.forEach(ev=>{ const it=document.createElement('div'); it.className='pop-item'; if(ev.cat) it.classList.add(ev.cat); const timeHtml=ev.time?`<div style="font-size:12px;color:#6b7780;margin-bottom:6px">${ev.time}</div>`:''; const pill=`<span class="pop-pill ${ev.cat}"></span>`; it.innerHTML=`${timeHtml}${pill}<strong style="vertical-align:middle">${ev.title}</strong><div style="font-size:12px;color:#6b7780">${ev.cat}</div>`; it.dataset.eventId=ev.id; it.dataset.eventDate=iso; it.addEventListener('click',()=>{ alert(`${ev.title}\nCategory: ${ev.cat}${ev.time?`\nTime: ${ev.time}`:''}\nDate: ${iso}`); }); pop.appendChild(it); }); }
    const rect=cellEl.getBoundingClientRect(); const gap=8; pop.classList.add('show'); pop.style.visibility='hidden'; const popRect=pop.getBoundingClientRect(); let top=window.scrollY+rect.top-popRect.height-gap; let left=window.scrollX+rect.left; const below=top<window.scrollY+6; if(below){ top=window.scrollY+rect.bottom+gap; pop.classList.remove('above'); pop.classList.add('below'); } else { pop.classList.remove('below'); pop.classList.add('above'); } left=Math.min(Math.max(left,8),window.scrollX+document.documentElement.clientWidth-popRect.width-8); const cellCenterX=window.scrollX+rect.left+rect.width/2; const arrowLeft=Math.min(Math.max(cellCenterX-left-6,8),popRect.width-18); pop.style.top=`${top}px`; pop.style.left=`${left}px`; pop.style.setProperty('--arrow-left', `${arrowLeft}px`); pop.style.visibility=''; if(!pointerInsideCalendar) pop.classList.remove('show'); }
  function scheduleHidePopover(){ if(popoverHideTimeout) clearTimeout(popoverHideTimeout); popoverHideTimeout=setTimeout(()=>{ if(popoverEl) popoverEl.classList.remove('show'); popoverHideTimeout=null; },300); }

  function renderUpcoming(){
    if(!upcomingList) return;
    const list=[];
    Object.keys(events).forEach(date=>{ const evs=events[date]; evs.forEach(e=>{ list.push({date,e}); }); });
    list.sort((a,b)=>new Date(a.date)-new Date(b.date));
    let future=list.filter(x=>new Date(x.date)>=new Date().setHours(0,0,0,0));
    if(upcomingAnchor){ future=future.filter(x=>new Date(x.date)>=new Date(upcomingAnchor)); }
    else { if(activeFilters.size>0){ future=future.filter(x=>activeFilters.has(x.e.cat)); } }
    if(future.length===0){
      upcomingList.textContent='No upcoming events';
      upcomingList.style.maxHeight='';
      return;
    }
    const isExpanded=upcomingList.classList.contains('expanded');
    upcomingList.innerHTML='';
    if(!isExpanded){
      // Collapsed preview
      const preview=future.slice(0,3);
      preview.forEach(item=>{
        const div=document.createElement('div');
        div.className='upcoming-item';
        div.textContent=`${item.date} — ${item.e.title}`;
        div.addEventListener('click',()=>{ upcomingAnchor=item.date; renderUpcoming(); });
        upcomingList.appendChild(div);
      });
      // Clear any fixed height when in collapsed mode
      upcomingList.style.maxHeight='';
      if(future.length>3){
        const more=document.createElement('div');
        more.className='see-all-item';
        more.textContent=`See all (${future.length-3} more)`;
        more.addEventListener('click',()=>{
          // Measure current collapsed height to lock card height during expand
          upcomingCollapsedHeight = upcomingList.offsetHeight;
          upcomingList.classList.remove('collapsed');
          upcomingList.classList.add('expanded');
          renderUpcoming();
        });
        upcomingList.appendChild(more);
      }
    } else {
      // Expanded with scroll, keep previous height
      const lockHeight = (upcomingCollapsedHeight && upcomingCollapsedHeight > 0) ? upcomingCollapsedHeight : upcomingList.offsetHeight;
      upcomingList.style.maxHeight = lockHeight + 'px';
      future.forEach(item=>{
        const div=document.createElement('div');
        div.className='upcoming-item';
        div.textContent=`${item.date} — ${item.e.title}`;
        div.addEventListener('click',()=>{ upcomingAnchor=item.date; renderUpcoming(); });
        upcomingList.appendChild(div);
      });
      const clear=document.createElement('div');
      clear.className='see-all-item';
      clear.textContent=upcomingAnchor?`Clear anchor`:'Collapse';
      clear.addEventListener('click',()=>{
        if(upcomingAnchor){ upcomingAnchor=null; }
        upcomingList.classList.remove('expanded');
        upcomingList.classList.add('collapsed');
        // Clear lock so height recalculates next time
        upcomingList.style.maxHeight='';
        upcomingCollapsedHeight = null;
        renderUpcoming();
      });
      upcomingList.appendChild(clear);
    }
  }

  function renderToday(){
    if(!todayListEl) return;
    const iso = selectedDate || (()=>{ const n=new Date(); return `${n.getFullYear()}-${String(n.getMonth()+1).padStart(2,'0')}-${String(n.getDate()).padStart(2,'0')}`; })();
    const todays = events[iso] || [];
    const filteredTodays = activeFilters.size>0 ? todays.filter(ev=>activeFilters.has(ev.cat)) : todays;
    // Base no-events condition
    if(todays.length===0){ todayListEl.textContent = 'No events today'; return; }
    // If a category is selected but nothing matches, show a clear empty state
    if(activeFilters.size>0 && filteredTodays.length===0){ todayListEl.textContent = 'No events for the selected category'; return; }
    todayListEl.innerHTML='';
    const isExpanded = todayListEl.classList.contains('expanded');
    if(!isExpanded){
      const preview = filteredTodays.slice(0,3);
      preview.forEach(ev=>{
        const div=document.createElement('div');
        div.className='today-item';
        const time=ev.time?`<div style="font-size:12px;color:#6b7780;margin-bottom:6px">${ev.time}</div>`:'';
        const cat=`<div style="font-size:12px;color:#6b7780">${ev.cat}</div>`;
        div.innerHTML=`${time}<strong>${ev.title}</strong>${cat}`;
        todayListEl.appendChild(div);
      });
      if(filteredTodays.length>3){
        const more=document.createElement('div');
        more.className='see-all-item';
        more.textContent=`See all (${filteredTodays.length-3} more)`;
        more.addEventListener('click',()=>{ todayListEl.classList.remove('collapsed'); todayListEl.classList.add('expanded'); renderToday(); });
        todayListEl.appendChild(more);
      }
    } else {
      filteredTodays.forEach(ev=>{
        const div=document.createElement('div');
        div.className='today-item';
        const time=ev.time?`<div style="font-size:12px;color:#6b7780;margin-bottom:6px">${ev.time}</div>`:'';
        const cat=`<div style="font-size:12px;color:#6b7780">${ev.cat}</div>`;
        div.innerHTML=`${time}<strong>${ev.title}</strong>${cat}`;
        todayListEl.appendChild(div);
      });
      const collapse=document.createElement('div');
      collapse.className='see-all-item';
      collapse.textContent='Collapse';
      collapse.addEventListener('click',()=>{ todayListEl.classList.remove('expanded'); todayListEl.classList.add('collapsed'); renderToday(); });
      todayListEl.appendChild(collapse);
    }
  }

  function setDarkMode(on){ try{ if(on) document.body.classList.add('dark'); else document.body.classList.remove('dark'); localStorage.setItem('theme_v1', on?'dark':'light'); } catch(e){} }
  try { if(localStorage.getItem('theme_v1')==='dark') setDarkMode(true); } catch(e){}
  // Initial fetch happens after first render setup
  if(toggleBtn){ const iconSun=toggleBtn.querySelector('.icon-sun'); const iconMoon=toggleBtn.querySelector('.icon-moon'); const setToggleIcon=(isDark)=>{ if(!iconSun||!iconMoon) return; if(isDark){ iconSun.style.display='none'; iconMoon.style.display='inline-flex'; } else { iconSun.style.display='inline-flex'; iconMoon.style.display='none'; } }; toggleBtn.addEventListener('click',()=>{ const isDark=document.body.classList.toggle('dark'); try{ localStorage.setItem('theme_v1', isDark?'dark':'light'); } catch(e){} if(isDark) toggleBtn.classList.add('on'); else toggleBtn.classList.remove('on'); setToggleIcon(isDark); }); setToggleIcon(document.body.classList.contains('dark')); }
  try { const searchIcon=document.querySelector('.search-icon'); if(searchIcon && searchInput){ searchIcon.addEventListener('click',(e)=>{ e.preventDefault(); searchInput.focus(); }); searchIcon.tabIndex=0; searchIcon.addEventListener('keydown',(e)=>{ if(e.key==='Enter'||e.key===' '){ e.preventDefault(); searchInput.focus(); } }); } } catch(e){}
  try { if(localStorage.getItem('theme_v1')==='dark' && toggleBtn) toggleBtn.classList.add('on'); } catch(e){}
  prevBtn.addEventListener('click',()=>{ view.month--; if(view.month<0){ view.month=11; view.year--; } render(); fetchEventsForCurrentView(); });
  nextBtn.addEventListener('click',()=>{ view.month++; if(view.month>11){ view.month=0; view.year++; } render(); fetchEventsForCurrentView(); });
  todayBtn.addEventListener('click',()=>{ const n=new Date(); view.month=n.getMonth(); view.year=n.getFullYear(); render(); fetchEventsForCurrentView(); });
  searchInput.addEventListener('input',()=>{ const q=searchInput.value.toLowerCase().trim(); if(!q){ render(); return; } const matchesByDate={}; Object.keys(events).forEach(date=>{ const evs=events[date]||[]; evs.forEach(ev=>{ if(ev.title && ev.title.toLowerCase().includes(q)){ matchesByDate[date]=matchesByDate[date]||[]; matchesByDate[date].push(ev); } }); }); const dayCells=Array.from(calendarGrid.querySelectorAll('.day')); dayCells.forEach(cell=>{ cell.classList.remove('search-match'); const numEl=cell.querySelector('.date-num'); if(!numEl) return; const dayText=numEl.textContent.trim().split('\n')[0].trim(); const year=view.year; const month=view.month+1; const d=parseInt(dayText,10); if(isNaN(d)) return; const iso=`${year}-${String(month).padStart(2,'0')}-${String(d).padStart(2,'0')}`; if(matchesByDate[iso]){ cell.classList.add('search-match'); } }); todayListEl.innerHTML=''; const dates=Object.keys(matchesByDate).sort(); if(dates.length===0){ todayListEl.textContent='No matching events'; return } dates.forEach(dt=>{ const header=document.createElement('div'); header.className='search-date'; header.textContent=dt; todayListEl.appendChild(header); matchesByDate[dt].forEach(ev=>{ const div=document.createElement('div'); div.className='today-item'; const time=ev.time?`<div style="font-size:12px;color:#6b7780;margin-bottom:6px">${ev.time}</div>`:''; const cat=`<div style="font-size:12px;color:#6b7780">${ev.cat}</div>`; div.innerHTML=`${time}<strong>${ev.title}</strong>${cat}`; todayListEl.appendChild(div); }); }); });
  // First paint then fetch real data
  render();
  fetchEventsForCurrentView();
  // robust hover handling
  try{
    let lastHoverIso = null;
    calendarGrid.addEventListener('mouseenter',()=>{ pointerInsideCalendar=true; });
    calendarGrid.addEventListener('mouseleave',(e)=>{
      const to = e.relatedTarget;
      // If moving into the popover, keep it open
      if(to && (to.closest && to.closest('.day-popover'))){ pointerInsideCalendar = true; return; }
      pointerInsideCalendar=false;
      try{ scheduleHidePopover(); } catch(err){ if(popoverEl) popoverEl.classList.remove('show'); }
    });
    calendarGrid.addEventListener('mouseover',(e)=>{
      const cell = e.target.closest('.day');
      if(!cell || !calendarGrid.contains(cell)) return;
      const iso = cell.dataset.iso;
      if(!iso) return;
      if(lastHoverIso === iso) return;
      lastHoverIso = iso;
      showDayPopover(cell, iso);
    });
    calendarGrid.addEventListener('mouseout',(e)=>{
      const to = e.relatedTarget;
      if(to && (to.closest && (to.closest('.day') || to.closest('.day-popover')))) return;
      lastHoverIso = null;
      scheduleHidePopover();
    });
  } catch(e){}
})();
