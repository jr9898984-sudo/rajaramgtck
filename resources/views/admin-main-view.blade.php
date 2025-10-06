<!doctype html>
<html lang="en">


<head>
    <style>
        /* Responsive sidebar: when sidebar is hidden, content goes full width */
        #layoutSidenav_content {
            margin-left: 250px;
            transition: margin-left 0.2s;
            padding-top: 56px;
        }
        #layoutSidenav_content.sidebar-collapsed {
            margin-left: 0 !important;
        }
        @media (max-width: 991.98px) {
            #layoutSidenav_content {
                margin-left: 0;
            }
        }
        #fixed-footer {
            position: fixed;
            left: 250px;
            bottom: 0;
            width: calc(100% - 250px);
            z-index: 1000;
            background: #fff;
            box-shadow: 0 -1px 4px rgba(0,0,0,0.04);
        }
        #fixed-footer.sidebar-collapsed {
            left: 0;
            width: 100%;
        }
        @media (max-width: 991.98px) {
            #fixed-footer {
                left: 0;
                width: 100%;
            }
        }
          /* Bootstrap 5 in use: legacy .form-group shim removed after full migration */
    </style>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title> {{env('APP_NAME')}}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="shortcut icon" href="/assets/img/logo.ico" />
    <!-- SweetAlert2 (centralized include) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.min.css" />
    <!-- <link rel="stylesheet" href="../assets/css/backend-plugin.min.css?v=1"> -->
    <link href="{{ asset('assets/css/sb-admin-2.min.css?v=1.7') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- (Removed stray broken link tag) -->
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Flatpickr CSS (core) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <!-- Flatpickr Month Select plugin CSS (global) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">


    @stack('styles')
     @livewireStyles
    <!-- Early jQuery load to satisfy legacy scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // jQuery guard + helper queue (moved early so other scripts depending on $ won't break)
        (function(){
            if(!window.$ && window.jQuery){ window.$ = window.jQuery; }
            if(!window.scriptQueue){ window.scriptQueue = []; }
            window.runQueuedScripts = function(){ if(!window.$) return; while(window.scriptQueue.length){ try{ window.scriptQueue.shift()(window.$); }catch(e){ console.error(e);} } };
            window.queueScript = function(fn){ if(window.$){ fn(window.$); } else { window.scriptQueue.push(fn); } };
            // Fallback loader if CDN failed (rare)
            window.addEventListener('load', function(){
                if(!window.$){
                    var s=document.createElement('script');
                    s.src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js';
                    s.onload=function(){ if(!window.$ && window.jQuery) window.$=window.jQuery; window.runQueuedScripts(); };
                    document.head.appendChild(s);
                } else {
                    window.runQueuedScripts();
                }
            });
        })();
    </script>
</head>

<body class="sb-nav-fixed">
    @include('admin-nav-side-bar.navbar')
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            @include('admin-nav-side-bar.sidebar')
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    @include($page)
                </div>
            </main>
            <div id="fixed-footer">
                @include('admin-nav-side-bar.footer')
            </div>
        </div>
    </div>
    <!-- Sidebar toggle moved to stacked scripts after jQuery load -->



    <!-- company-hierarchy-->

    @if(isset($statesandcitiesandzones) && !empty($statesandcitiesandzones))
        <script>
            const statesandcitiesandzones = @json($statesandcitiesandzones);
        </script>
    @endif




    <!-- Backend Bundle JavaScript -->
    <script src="{{ asset('assets/js/sb-admin-2.min.js') }}"></script>
    <script src="{{ asset('assets/js/common-js.js') }}"></script>
    <!-- Chart Custom JavaScript -->
    <!-- <script src="../assets/js/customizer.js" defer></script> -->





    <!-- SweetAlert2 JS centralized -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.min.js"></script>
    <!-- SweetAlert helpers (confirm/toast/ajax wrappers) -->
    <script src="/assets/js/swal-helpers.js"></script>

    <!-- jQuery already loaded early in <head> -->
    <!-- simple-datatables removed from static load; now lazy-loaded when needed -->
    <!-- Bootstrap 5.3.x -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Modal helpers (extracted) -->
    <script src="/assets/js/modal-helpers.js"></script>
    <!-- Flatpickr JS + Month Select plugin (global) -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
    <!-- Font Awesome JS (optional, for icons) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>


    <!-- jQuery guard already initialized in head -->
    @stack('scripts')
    <!-- Lazy loader for simple-datatables: loads only if a table[data-datatable] is present or added -->
    <script>
    (function(){
        const SELECTOR = 'table[data-datatable]';
        let loading = false;

        function hasTables(){ return document.querySelector(SELECTOR); }

        function ensureCss(){
            if(!document.querySelector('link[data-simple-datatables-css]')){
                const l=document.createElement('link');
                l.rel='stylesheet';
                l.href='https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css';
                l.setAttribute('data-simple-datatables-css','1');
                document.head.appendChild(l);
            }
        }

        function loadLibrary(cb){
            if(window.simpleDatatables){ cb && cb(); return; }
            if(loading){
                document.addEventListener('simple-datatables-ready', () => cb && cb(), { once:true });
                return;
            }
            loading = true;
            ensureCss();
            const s=document.createElement('script');
            s.src='https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js';
            s.onload=function(){
                loading = false;
                document.dispatchEvent(new Event('simple-datatables-ready'));
                autoInit();
                cb && cb();
            };
            s.onerror=function(){ loading=false; console.warn('Failed to load simple-datatables'); };
            document.head.appendChild(s);
        }

        function initTable(table){
            if(table._dt || !window.simpleDatatables) return;
            try { table._dt = new simpleDatatables.DataTable(table); } catch(e){ console.warn('DataTable init failed', e); }
        }

        function autoInit(){ document.querySelectorAll(SELECTOR).forEach(initTable); }

        // Observe dynamic DOM changes (Livewire/AJAX)
        if(window.MutationObserver){
            new MutationObserver(muts => {
                let need=false;
                muts.forEach(m => m.addedNodes.forEach(node => {
                    if(node.nodeType===1){
                        if(node.matches && node.matches(SELECTOR)) need=true;
                        else if(node.querySelector && node.querySelector(SELECTOR)) need=true;
                    }
                }));
                if(need){
                    if(window.simpleDatatables) autoInit(); else loadLibrary();
                }
            }).observe(document.body, {childList:true, subtree:true});
        }

        // Initial detection
        if(hasTables()) loadLibrary(autoInit);

        // Expose manual refresh
        window.refreshAutoDatatables = function(){
            if(window.simpleDatatables) autoInit(); else if(hasTables()) loadLibrary(autoInit);
        };
    })();
    </script>
    <script src="/assets/js/legacy-inline-handlers.js"></script>
    <script src="{{ asset('assets/js/flatpickr-modal.js') }}?v={{ filemtime(public_path('assets/js/flatpickr-modal.js')) }}"></script>
@stack('modals')
@livewireScripts
</body>

<style>
    /* Prevent content from overlapping the fixed navbar */
    #layoutSidenav_content {
        padding-top: 56px;
        padding-bottom: 56px; /* Adjust if your navbar height is different */
    }

    /* Prevent main content from overlapping sidebar */
    #layoutSidenav_content {
        margin-left: 250px;
        transition: margin-left 0.2s;
    }
    #fixed-footer {
        position: fixed;
        left: 250px;
        bottom: 0;
        width: calc(100% - 250px);
        z-index: 1000;
        background: #fff;
        box-shadow: 0 -1px 4px rgba(0,0,0,0.04);
    }
    @media (max-width: 991.98px) {
        #layoutSidenav_content {
            margin-left: 0;
        }
        #fixed-footer {
            left: 0;
            width: 100%;
        }
    }
</style>
