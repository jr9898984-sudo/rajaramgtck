// Consolidated legacy jQuery handlers
(function(){
  const readyFns = [];
  function onReady(fn){
    if(document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn); else fn();
  }
  onReady(function(){
    const $ = window.jQuery; if(!$) return;
    // Sidebar collapse
    $('#sidebarToggle').on('click', function(){
      $('#layoutSidenav_content, #fixed-footer').toggleClass('sidebar-collapsed');
    });
    // Branch city restore (if element exists)
    const oldBranchCity = document.querySelector('meta[name="old-branch-city"]')?.content || null;
    if(oldBranchCity && $('#branch_city').length){ $('#branch_city').val(oldBranchCity); }
  });
})();
