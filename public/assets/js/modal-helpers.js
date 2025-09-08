// Bootstrap 5 modal helper utilities (extracted from layout)
(function(){
  if(!window.bootstrap || !window.bootstrap.Modal) return;
  window.showBsModal = function(selector){
    const el = typeof selector === 'string' ? document.querySelector(selector) : selector;
    if(!el) return;
    bootstrap.Modal.getOrCreateInstance(el).show();
  };
  window.hideBsModal = function(selector){
    const el = typeof selector === 'string' ? document.querySelector(selector) : selector;
    if(!el) return;
    const inst = bootstrap.Modal.getInstance(el);
    if(inst) inst.hide();
  };
  // Ensure existing modal elements have instances (no auto-show)
  function ensure(){
    document.querySelectorAll('.modal').forEach(m=>{
      if(!bootstrap.Modal.getInstance(m)){
        bootstrap.Modal.getOrCreateInstance(m,{backdrop:true,keyboard:true,focus:true});
      }
    });
  }
  ensure();
  if(window.MutationObserver){
    new MutationObserver(muts=>{
      for(const mut of muts){
        for(const n of mut.addedNodes||[]){
          if(n.nodeType===1 && (n.classList?.contains('modal') || n.querySelector?.('.modal'))){
            ensure();
            return;
          }
        }
      }
    }).observe(document.body,{childList:true,subtree:true});
  }
  // Safe dismiss guard
  document.addEventListener('click', function(ev){
    const dismiss = ev.target.closest('[data-bs-dismiss="modal"]');
    if(!dismiss) return;
    const modalEl = dismiss.closest('.modal');
    if(!modalEl) return;
    if(!bootstrap.Modal.getInstance(modalEl)){
      bootstrap.Modal.getOrCreateInstance(modalEl);
    }
  }, true);
})();
