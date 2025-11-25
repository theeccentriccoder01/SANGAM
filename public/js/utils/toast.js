// Lightweight accessible toast utility
// Exposes window.SangamUI.toast with info/success/error methods
(function(){
  const rootId = 'sangam-toast-root';
  function ensureRoot(){
    let root = document.getElementById(rootId);
    if(!root){
      root = document.createElement('div');
      root.id = rootId;
      root.setAttribute('aria-live','polite');
      root.setAttribute('aria-atomic','false');
      root.style.cssText = [
        'position:fixed','left:50%','bottom:20px','transform:translateX(-50%)','z-index:2000',
        'display:flex','flex-direction:column','gap:10px','pointer-events:none'
      ].join(';');
      document.body.appendChild(root);
    }
    return root;
  }

  function show(message, variant){
    const root = ensureRoot();
    const el = document.createElement('div');
    el.className = 'toast';
    el.role = 'status';
    el.textContent = message;
    el.style.cssText = [
      'min-width:240px','max-width:90vw','pointer-events:auto',
      'margin:0 auto','padding:12px 16px','border-radius:10px','font-weight:600','box-shadow:0 8px 24px rgba(0,0,0,.2)',
      'color:#fff','background:'+(
        variant==='success' ? '#16a34a' : variant==='error' ? '#dc2626' : 'var(--accent-red,#ef4444)'
      ),
      'text-align:center','opacity:0','transform:translateY(8px)','transition:opacity .2s ease, transform .2s ease'
    ].join(';');
    root.appendChild(el);
    requestAnimationFrame(()=>{ el.style.opacity='1'; el.style.transform='translateY(0)'; });
    const timeout = setTimeout(()=> close(), 3000);
    function close(){
      clearTimeout(timeout);
      el.style.opacity='0'; el.style.transform='translateY(8px)';
      setTimeout(()=>{ el.remove(); if(!root.children.length) root.remove(); }, 200);
    }
    el.addEventListener('click', close);
    return { close };
  }

  const api = {
    info: (msg) => show(msg, 'info'),
    success: (msg) => show(msg, 'success'),
    error: (msg) => show(msg, 'error')
  };

  window.SangamUI = window.SangamUI || {};
  window.SangamUI.toast = api;
  // Clubs compatibility shim
  if(typeof window.__clubs_toast !== 'function'){
    window.__clubs_toast = function(msg){ try { window.SangamUI.toast.info(msg); } catch(_){} };
  }
})();
