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
    <link href="../assets/css/sb-admin-2.min.css?v=1.5" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet"
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    @livewireStyles
    @stack('styles')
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
    <script src="../assets/js/sb-admin-2.min.js"></script>
    <script src="../assets/js/common-js.js"></script>
    <!-- Chart Custom JavaScript -->
    <!-- <script src="../assets/js/customizer.js" defer></script> -->





    <!-- SweetAlert2 JS centralized -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.12.4/dist/sweetalert2.min.js"></script>

    <!-- jQuery already loaded early in <head> -->
    <!-- simple-datatables (kept; jQuery DataTables removed) -->
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <!-- Bootstrap 5.3.x (centralized upgrade) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <!-- Font Awesome JS (optional, for icons) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>


    <!-- jQuery guard already initialized in head -->
    @stack('scripts')
    <!-- Global simple-datatables auto initializer: any <table data-datatable> will be enhanced -->
    <script>
        (function(){
            function initTable(table){
                if (table._dt) return; // prevent double init
                try { table._dt = new simpleDatatables.DataTable(table); } catch(e){ console.warn('DataTable init failed', e); }
            }
            function scan(){ document.querySelectorAll('table[data-datatable]')?.forEach(initTable); }
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', scan);
            } else {
                scan();
            }
            // Optional: support dynamic inserts (Livewire / AJAX) using a lightweight observer
            if (window.MutationObserver){
                new MutationObserver(function(muts){
                    for (const m of muts){
                        for (const node of m.addedNodes||[]) {
                            if (node.nodeType === 1){ // element
                                if (node.matches && node.matches('table[data-datatable]')) initTable(node);
                                node.querySelectorAll && node.querySelectorAll('table[data-datatable]')?.forEach(initTable);
                            }
                        }
                    }
                }).observe(document.body, {childList:true, subtree:true});
            }
            // Expose helper in case custom pages want manual re-scan
            window.refreshAutoDatatables = scan;
            // Legacy .form-group normalization removed (fully migrated)
        })();
    </script>
    <script defer>
        queueScript(function($){
            // jQuery modal shim for Bootstrap 5 (maintain legacy $(...).modal('show') calls)
            if ($ && !$.fn.modal && window.bootstrap && bootstrap.Modal) {
                (function($){
                    $.fn.modal = function(action){
                        return this.each(function(){
                            var inst = bootstrap.Modal.getInstance(this) || new bootstrap.Modal(this);
                            if(action === 'show') inst.show();
                            else if(action === 'hide') inst.hide();
                        });
                    };
                })(jQuery);
            }

            // Sidebar toggle logic
            $('#sidebarToggle').on('click', function(){
                $('#layoutSidenav_content, #fixed-footer').toggleClass('sidebar-collapsed');
            });
            function setCityData() {
                if ($('#branch_city') !== undefined)
                    $('#branch_city').val({{old('branch_city')}})
            }
            setCityData();
        });
    </script>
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
