// UO Admin Panel - JavaScript

// Toast Notification
function showToast(msg, type = 'success') {
  const t = document.getElementById('toast');
  if (!t) return;
  t.textContent = msg;
  t.className = 'admin-toast show ' + type;
  setTimeout(() => t.className = 'admin-toast', 3500);
}

// Confirm Dialog
let confirmCallback = null;
function confirmDelete(msg, cb) {
  document.getElementById('confirmMsg').textContent = msg || 'Are you sure you want to delete this item?';
  document.getElementById('confirmModal').style.display = 'flex';
  confirmCallback = cb;
}
function closeConfirm() {
  document.getElementById('confirmModal').style.display = 'none';
  confirmCallback = null;
}
document.addEventListener('DOMContentLoaded', () => {
  const yes = document.getElementById('confirmYes');
  if (yes) yes.addEventListener('click', () => {
    if (confirmCallback) confirmCallback();
    closeConfirm();
  });

  // Sidebar overlay close on mobile
  document.addEventListener('click', e => {
    const sb = document.getElementById('sidebar');
    if (sb && sb.classList.contains('open') && !sb.contains(e.target) && !e.target.closest('.sidebar-toggle')) {
      sb.classList.remove('open');
    }
  });

  // Auto-hide flash messages
  document.querySelectorAll('.alert-auto').forEach(el => {
    setTimeout(() => el.style.display = 'none', 4000);
  });

  // Image preview on file input change
  document.querySelectorAll('input[type=file][data-preview]').forEach(inp => {
    inp.addEventListener('change', function() {
      const prev = document.getElementById(this.dataset.preview);
      if (!prev || !this.files[0]) return;
      const reader = new FileReader();
      reader.onload = e => { prev.src = e.target.result; prev.style.display = 'block'; };
      reader.readAsDataURL(this.files[0]);
    });
  });

  // Upload zone drag & drop
  document.querySelectorAll('.upload-zone').forEach(zone => {
    zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('drag'); });
    zone.addEventListener('dragleave', () => zone.classList.remove('drag'));
    zone.addEventListener('drop', e => {
      e.preventDefault(); zone.classList.remove('drag');
      const inp = zone.querySelector('input[type=file]');
      if (inp && e.dataTransfer.files.length) {
        inp.files = e.dataTransfer.files;
        inp.dispatchEvent(new Event('change'));
      }
    });
    zone.addEventListener('click', () => zone.querySelector('input[type=file]')?.click());
  });

  // Search filter (client-side)
  const searchInp = document.getElementById('tableSearch');
  if (searchInp) {
    searchInp.addEventListener('input', function() {
      const q = this.value.toLowerCase();
      document.querySelectorAll('tbody tr').forEach(tr => {
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  }

  // Slug auto-generate from title
  const titleInp = document.getElementById('titleInput');
  const slugInp  = document.getElementById('slugInput');
  if (titleInp && slugInp) {
    titleInp.addEventListener('input', function() {
      if (!slugInp.dataset.manual) {
        slugInp.value = this.value.toLowerCase().replace(/[^a-z0-9]+/g,'-').replace(/^-|-$/g,'');
      }
    });
    slugInp.addEventListener('input', () => slugInp.dataset.manual = '1');
  }
});

// AJAX helper
async function apiPost(url, data) {
  const fd = new FormData();
  Object.entries(data).forEach(([k,v]) => fd.append(k, v));
  const res = await fetch(url, { method: 'POST', body: fd });
  return res.json();
}

// Toggle publish status
function toggleStatus(id, module, currentStatus) {
  const newStatus = currentStatus == 1 ? 0 : 1;
  apiPost('api.php', { action: 'toggle_status', id, module, status: newStatus })
    .then(r => {
      if (r.success) {
        showToast(newStatus ? 'Published!' : 'Unpublished!', 'success');
        setTimeout(() => location.reload(), 800);
      } else showToast(r.message || 'Error', 'error');
    });
}

// Delete record
function deleteRecord(id, module) {
  confirmDelete('Are you sure you want to delete this item? This cannot be undone.', () => {
    apiPost('api.php', { action: 'delete', id, module })
      .then(r => {
        if (r.success) { showToast('Deleted successfully!', 'success'); setTimeout(() => location.reload(), 800); }
        else showToast(r.message || 'Error deleting', 'error');
      });
  });
}

// Reorder (display_order)
function updateOrder(id, module, order) {
  apiPost('api.php', { action: 'update_order', id, module, order });
}
