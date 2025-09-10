(function(global){
    'use strict';
    function ready(fn){ if(document.readyState !== 'loading') fn(); else document.addEventListener('DOMContentLoaded', fn); }

    function getCsrfToken(){
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    function ensureSwal(){
        if(!global.Swal){ console.warn('[swal-helpers] SweetAlert2 not loaded yet'); return false; }
        return true;
    }

    function confirm(options){
        if(!ensureSwal()) return Promise.resolve(false);
        const {
            title='Are you sure?',
            html='This action cannot be undone.',
            icon='warning',
            confirmButtonText='Yes',
            cancelButtonText='Cancel',
            confirmButtonColor='#d33',
            cancelButtonColor='#3085d6',
            showCancelButton=true,
            reverseButtons=true,
        } = options || {};
        return Swal.fire({ title, html, icon, showCancelButton, confirmButtonText, cancelButtonText, confirmButtonColor, cancelButtonColor, reverseButtons })
            .then(r => r.isConfirmed);
    }

    function toast({icon='success', title='', timer=2500, position='top-end'}={}){
        if(!ensureSwal()) return;
        const Toast = Swal.mixin({ toast:true, position, showConfirmButton:false, timer, timerProgressBar:true });
        return Toast.fire({ icon, title });
    }

    function success(message='Operation completed successfully.'){
        if(!ensureSwal()) return Promise.resolve();
        return Swal.fire({ title:'Success', text:message, icon:'success' });
    }

    function error(message='Something went wrong.'){
        if(!ensureSwal()) return Promise.resolve();
        return Swal.fire({ title:'Error', text:message, icon:'error' });
    }

    function confirmDelete({ itemLabel='item', itemName='', confirmButtonText='Yes, delete it!', cancelButtonText='Cancel' }={}){
        const safeName = itemName ? `"<span style=\"color:red;\">${itemName}</span>"` : '';
        return confirm({
            title: 'Are you sure?',
            html: `Do you really want to delete the ${itemLabel} ${safeName}?`,
            icon: 'warning',
            confirmButtonText,
            cancelButtonText,
            confirmButtonColor:'#d33',
            cancelButtonColor:'#3085d6'
        });
    }

    function buildQuery(data){
        if(!data) return null;
        if(typeof data === 'string') return data;
        if(data instanceof FormData) return data;
        return JSON.stringify(data);
    }

    function ajax({ url, method='GET', data=null, headers={}, expectJson=true, successMessage='', errorMessage='An error occurred.', redirect='', onSuccess, onError }){
        const fetchSupported = typeof fetch === 'function';
        const finalHeaders = Object.assign({}, headers);
        if(!(data instanceof FormData)){
            if(!finalHeaders['Content-Type'] && method !== 'GET' && method !== 'HEAD'){
                finalHeaders['Content-Type'] = 'application/json';
            }
        }
        // CSRF for Laravel (exclude GET/HEAD/OPTIONS)
        if(!['GET','HEAD','OPTIONS'].includes(method.toUpperCase())){
            finalHeaders['X-CSRF-TOKEN'] = getCsrfToken();
        }
        const body = (method.toUpperCase()==='GET'||method.toUpperCase()==='HEAD') ? undefined : buildQuery(data);

        function handleSuccess(payload){
            if(successMessage) success(successMessage).then(()=>{ if(redirect) location.href = redirect; });
            else if(redirect) location.href = redirect; else if(successMessage) success(successMessage);
            onSuccess && onSuccess(payload);
        }
        function handleError(err){
            console.error('[swal-helpers] ajax error', err);
            if(errorMessage) error(errorMessage);
            onError && onError(err);
        }

        if(fetchSupported){
            return fetch(url, { method, headers:finalHeaders, body })
                .then(res => {
                    if(!res.ok) throw new Error('HTTP '+res.status);
                    return expectJson ? res.json().catch(()=>null) : res.text();
                })
                .then(handleSuccess)
                .catch(handleError);
        }
        // Fallback to jQuery if available
        if(global.$){
            return $.ajax({ url, method, data: (body && finalHeaders['Content-Type']==='application/json')? body: data, headers:finalHeaders, processData: !(data instanceof FormData), contentType: (data instanceof FormData)? false : finalHeaders['Content-Type'] || 'application/json', dataType: expectJson ? 'json':'text' })
                .done(handleSuccess)
                .fail(handleError);
        }
        console.warn('[swal-helpers] Neither fetch nor jQuery available for ajax call');
        return Promise.reject(new Error('No ajax transport available'));
    }

    // Convenience: delete with confirm + redirect
    function deleteWithConfirm({ url, itemLabel='item', itemName='', method='GET', successMessage='Deleted successfully.', errorMessage='Delete failed.', redirect='/'}={}){
        return confirmDelete({ itemLabel, itemName }).then(conf => {
            if(!conf) return false;
            return ajax({ url, method, successMessage, errorMessage, redirect });
        });
    }

    global.SwalHelpers = { confirm, toast, success, error, ajax, confirmDelete, deleteWithConfirm };

    // Auto-upgrade existing buttons with data-delete-url attribute (progressive enhancement)
    ready(function(){
        document.body.addEventListener('click', function(e){
            const btn = e.target.closest('[data-delete-url]');
            if(!btn) return;
            e.preventDefault();
            const url = btn.getAttribute('data-delete-url');
            const name = btn.getAttribute('data-item-name') || '';
            const label = btn.getAttribute('data-item-label') || 'item';
            deleteWithConfirm({ url, itemLabel:label, itemName:name, redirect: btn.getAttribute('data-redirect') || '' });
        });
    });
})(window);
