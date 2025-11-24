(function(){
  function selectTab(name){
    document.querySelectorAll('.tab-link').forEach(function(btn){
      var isActive = btn.getAttribute('data-tab') === name;
      btn.classList.toggle('active', isActive);
      btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
    });
    document.querySelectorAll('.tab-panel').forEach(function(p){
      p.classList.toggle('active', p.id === 'tab-' + name);
    });
  }
  document.addEventListener('click', function(e){
    var btn = e.target.closest('.tab-link');
    if (!btn) return;
    var name = btn.getAttribute('data-tab');
    if (!name) return;
    e.preventDefault();
    selectTab(name);
  });
})();
