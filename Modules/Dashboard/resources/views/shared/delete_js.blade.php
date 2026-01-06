<script>
// Generic DeleteManager for single and bulk deletions using AJAX and Bootstrap modals
(function(){
  window.DeleteManager = function(config){
    const baseUrl = config.baseUrl; // e.g., /dashboard/users
    const bulkUrl = config.bulkUrl || baseUrl; // e.g., /dashboard/users
    const wrapper = document.querySelector(config.wrapperSelector);
    const selectAllId = config.selectAllId; // e.g., '#select-all'
    const rowCheckboxClass = config.rowCheckboxClass; // e.g., '.row-select'
    const deleteOneBtnClass = config.deleteOneBtnClass; // e.g., '.delete-one-btn'
    const bulkDeleteBtnId = config.bulkDeleteBtnId; // e.g., '#bulk-delete-btn'
    const refreshFn = config.refreshFn; // function to refresh table
    const singleModalId = config.singleModalId; // e.g., '#deleteOneModal'
    const bulkModalId = config.bulkModalId; // e.g., '#deleteAllModal'
    const singleConfirmId = config.singleConfirmId; // e.g., '#confirmDeleteOne'
    const bulkConfirmId = config.bulkConfirmId; // e.g., '#confirmDeleteAll'

    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    function notifySuccess(text){
      try{
        if(window.toastr){ toastr.success(text); return; }
        if(window.Noty){ new Noty({ type: 'success', text, layout: 'topRight', timeout: 3000 }).show(); return; }
        if(window.flasher && typeof flasher === 'object' && typeof flasher.success === 'function'){
          flasher.success(text);
          return;
        }
      }catch(e){ /* ignore */ }
      // Fallback
      console.log(text);
    }

    function notifyError(text){
      try{
        if(window.toastr){ toastr.error(text); return; }
        if(window.Noty){ new Noty({ type: 'error', text, layout: 'topRight', timeout: 4000 }).show(); return; }
        if(window.flasher && typeof flasher === 'object' && typeof flasher.error === 'function'){
          flasher.error(text);
          return;
        }
      }catch(e){ /* ignore */ }
      console.error(text);
    }

    function openModal(id){
      const el = document.querySelector(id);
      if(!el) return;
      if (window.bootstrap && bootstrap.Modal) {
        const m = bootstrap.Modal.getOrCreateInstance(el);
        m.show();
      } else {
        el.style.display = 'block';
        el.classList.add('show');
      }
    }

    function closeModal(id){
      const el = document.querySelector(id);
      if(!el) return;
      if (window.bootstrap && bootstrap.Modal) {
        const m = bootstrap.Modal.getOrCreateInstance(el);
        m.hide();
      } else {
        el.style.display = 'none';
        el.classList.remove('show');
      }
    }

    function getSelectedIds(){
      const ids = [];
      wrapper?.querySelectorAll(rowCheckboxClass).forEach(cb => { if(cb.checked){ ids.push(parseInt(cb.value, 10)); } });
      return ids.filter(n => !isNaN(n));
    }

    function deleteOne(id){
      // Ensure we do not append ID after query string
      const base = (baseUrl || '').split('?')[0].replace(/\/$/, '');
      return fetch(`${base}/${id}`, {
        method: 'DELETE',
        headers: {
          'Content-Type': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          ...(csrf ? {'X-CSRF-TOKEN': csrf} : {})
        }
      }).then(async r => {
        const data = await r.json().catch(() => ({}));
        if(!r.ok || (data && data.ok === false)) {
          const msg = (data && data.message) ? data.message : 'تعذر حذف العنصر';
          throw new Error(msg);
        }
        return data;
      });
    }

    function deleteBulk(ids){
      const bulk = (bulkUrl || '').split('?')[0];
      return fetch(bulk, {
        method: 'DELETE',
        headers: {
          'Content-Type': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          ...(csrf ? {'X-CSRF-TOKEN': csrf} : {})
        },
        body: JSON.stringify({ ids })
      }).then(async r => {
        const data = await r.json().catch(() => ({}));
        if(!r.ok || (data && data.ok === false)) {
          const msg = (data && data.message) ? data.message : 'تعذر حذف المحدد';
          throw new Error(msg);
        }
        return data;
      });
    }

    // Attach events
    function attach(){
      // header select all (bind once)
      const selectAll = document.querySelector(selectAllId);
      if(selectAll && !selectAll.dataset.dmBound){
        selectAll.addEventListener('change', () => {
          wrapper?.querySelectorAll(rowCheckboxClass).forEach(cb => { cb.checked = selectAll.checked; });
        });
        selectAll.dataset.dmBound = '1';
      }

      // per-row delete buttons (delegate; bind once on wrapper)
      if(wrapper && !wrapper.dataset.dmDeleteClickBound){
        wrapper.addEventListener('click', (e) => {
          const btn = e.target.closest(deleteOneBtnClass);
          if(btn){
            e.preventDefault();
            const id = btn.getAttribute('data-id');
            btn.setAttribute('data-pending-id', id);
            openModal(singleModalId);
          }
        });
        wrapper.dataset.dmDeleteClickBound = '1';
      }

      // confirm single
      const singleConfirm = document.querySelector(singleConfirmId);
      if(singleConfirm && !singleConfirm.dataset.dmBound){
        singleConfirm.addEventListener('click', async () => {
          try {
            const id = wrapper?.querySelector(`${deleteOneBtnClass}[data-pending-id]`)?.getAttribute('data-pending-id');
            if(!id) return;
            const res = await deleteOne(id);
            closeModal(singleModalId);
            wrapper?.querySelectorAll(`${deleteOneBtnClass}[data-pending-id]`).forEach(b => b.removeAttribute('data-pending-id'));
            notifySuccess(res?.message || 'تم حذف العنصر بنجاح');
            refreshFn && refreshFn();
          } catch(err) {
            notifyError(err?.message || 'تعذر حذف العنصر');
          }
        });
        singleConfirm.dataset.dmBound = '1';
      }

      // bulk delete trigger
      const bulkBtn = document.querySelector(bulkDeleteBtnId);
      if(bulkBtn && !bulkBtn.dataset.dmBound){
        bulkBtn.addEventListener('click', (e) => {
          e.preventDefault();
          openModal(bulkModalId);
        });
        bulkBtn.dataset.dmBound = '1';
      }

      // confirm bulk
      const bulkConfirm = document.querySelector(bulkConfirmId);
      if(bulkConfirm && !bulkConfirm.dataset.dmBound){
        bulkConfirm.addEventListener('click', async () => {
          try {
            const ids = getSelectedIds();
            if(ids.length === 0){
              closeModal(bulkModalId);
              return;
            }
            const res = await deleteBulk(ids);
            closeModal(bulkModalId);
            notifySuccess(res?.message || 'تم حذف المحدد بنجاح');
            refreshFn && refreshFn();
          } catch(err) {
            notifyError(err?.message || 'تعذر حذف المحدد');
          }
        });
        bulkConfirm.dataset.dmBound = '1';
      }
    }

    this.attach = attach;
  };
})();
</script>
