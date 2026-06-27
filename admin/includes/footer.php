<?php ?>
  </div>
</div>
<div id="toast" class="admin-toast"></div>
<div id="confirmModal" class="modal-overlay" style="display:none">
  <div class="modal-box">
    <h3 id="confirmTitle">Confirm Delete</h3>
    <p id="confirmMsg">Are you sure you want to delete this item? This cannot be undone.</p>
    <div class="modal-actions">
      <button class="btn btn-danger" id="confirmYes">Yes, Delete</button>
      <button class="btn btn-secondary" onclick="closeConfirm()">Cancel</button>
    </div>
  </div>
</div>
<script src="<?= ADMIN_URL ?>assets/admin.js"></script>
</body>
</html>
