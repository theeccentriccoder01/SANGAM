// Minimal accessible modal utility
// window.SangamUI.modal.open({ title, content (HTMLElement|string), labelledById?, onClose?, closable?:true, buttons?: [{text, variant, onClick}] })
(function(){
  const FOCUSABLE = 'a[href], area[href], input:not([disabled]), select:not([disabled]), textarea:not([disabled]), button:not([disabled]), iframe, audio[controls], video[controls], [tabindex]:not([tabindex="-1"])';
  let lastActive = null;

  function lockScroll(){
    const s = document.documentElement.style;
    if(s.overflow==='hidden') return;
    s.setProperty('--_prev-overflow', s.overflow || '');
    s.overflow='hidden';
  }
  function unlockScroll(){
    const s = document.documentElement.style;
    const prev = s.getPropertyValue('--_prev-overflow');
    s.overflow = prev || '';
    s.removeProperty('--_prev-overflow');
  }

  function trapFocus(container){
    function onKey(e){
      if(e.key !== 'Tab') return;
      const nodes = Array.from(container.querySelectorAll(FOCUSABLE)).filter(n=>n.offsetParent!==null || container===n);
      if(nodes.length===0){ e.preventDefault(); return; }
      const first = nodes[0], last = nodes[nodes.length-1];
      if(e.shiftKey && document.activeElement === first){ e.preventDefault(); last.focus(); }
      else if(!e.shiftKey && document.activeElement === last){ e.preventDefault(); first.focus(); }
    }
    container.addEventListener('keydown', onKey);
    return ()=> container.removeEventListener('keydown', onKey);
  }

  function open(opts){
    const { title, content, labelledById, onClose, closable=true, buttons=[] } = opts || {};
    lastActive = document.activeElement;
    lockScroll();

    const overlay = document.createElement('div');
    overlay.className = 'sgm-modal-overlay';
    overlay.setAttribute('role','dialog');
    overlay.setAttribute('aria-modal','true');
    overlay.style.cssText = [
      'position:fixed','inset:0','background:rgba(0,0,0,.45)','display:flex','align-items:center','justify-content:center','z-index:2050'
    ].join(';');

    const panel = document.createElement('div');
    panel.className = 'sgm-modal-panel';
    panel.style.cssText = [
      'background:#fff','color:#111','border-radius:14px','box-shadow:0 20px 80px rgba(0,0,0,.3)','width:min(560px,92vw)','max-height:85vh','overflow:auto','padding:16px'
    ].join(';');

    const header = document.createElement('div');
    header.style.cssText = 'display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:8px;';
    const h = document.createElement('h3');
    h.textContent = title || '';
    h.id = labelledById || ('sgm-modal-title-'+Date.now());
    if(!labelledById) overlay.setAttribute('aria-labelledby', h.id);
    header.appendChild(h);
    if(closable){
      const closeBtn = document.createElement('button');
      closeBtn.type='button';
      closeBtn.setAttribute('aria-label','Close dialog');
      closeBtn.textContent='×';
      closeBtn.style.cssText = 'font-size:20px;line-height:1;width:36px;height:36px;border:none;border-radius:8px;background:#f3f4f6;cursor:pointer;';
      closeBtn.addEventListener('click', close);
      header.appendChild(closeBtn);
    }

    const body = document.createElement('div');
    if(typeof content === 'string'){ body.innerHTML = content; } else if(content instanceof HTMLElement){ body.appendChild(content); }
    body.style.cssText = 'padding:6px 2px;';

    const footer = document.createElement('div');
    footer.style.cssText = 'display:flex;justify-content:flex-end;gap:10px;margin-top:12px;';
    buttons.forEach(b=>{
      const btn = document.createElement('button');
      btn.type='button';
      btn.textContent = b.text || 'OK';
      const bg = b.variant==='danger' ? '#dc2626' : b.variant==='primary' ? '#dc2626' : '#e5e7eb';
      const color = b.variant ? '#fff' : '#111827';
      btn.style.cssText = `padding:10px 14px;border:none;border-radius:10px;background:${bg};color:${color};font-weight:600;cursor:pointer;`;
      btn.addEventListener('click', ()=>{ try{ b.onClick && b.onClick(close); } finally { if(b.close !== false) close(); } });
      footer.appendChild(btn);
    });

    panel.appendChild(header);
    panel.appendChild(body);
    if(buttons.length) panel.appendChild(footer);
    overlay.appendChild(panel);
    document.body.appendChild(overlay);

    const untrap = trapFocus(overlay);
    function close(){
      try { onClose && onClose(); } catch(_){ }
      untrap();
      overlay.remove();
      unlockScroll();
      if(lastActive && typeof lastActive.focus==='function') lastActive.focus();
    }

    function onKey(e){ if(e.key==='Escape' && closable) close(); }
    function onBackdrop(e){ if(e.target===overlay && closable) close(); }
    overlay.addEventListener('keydown', onKey);
    overlay.addEventListener('click', onBackdrop);
    setTimeout(()=>{ // focus first focusable or panel
      const first = overlay.querySelector(FOCUSABLE);
      (first || panel).focus && (first || panel).focus();
    });

    return { close };
  }

  window.SangamUI = window.SangamUI || {};
  window.SangamUI.modal = { open };
})();
