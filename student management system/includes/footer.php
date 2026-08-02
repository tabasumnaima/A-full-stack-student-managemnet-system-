<?php
/**
 * ============================================================
 *  footer.php
 *  Closes the layout opened by header.php and loads:
 *  - Loading spinner overlay (for form submissions)
 *  - Delete confirmation modal
 *  - Main JavaScript file
 * ============================================================
 */

if ($authPage):
    /* Close the auth layout: </div> auth-card, </div> auth-wrapper */
?>
        </div><!-- /.auth-card -->
    </div><!-- /.auth-wrapper -->
<?php else: ?>
        </main><!-- /.main-content -->
    </div><!-- /.app-shell -->

    <!-- Dark overlay shown behind the sidebar on mobile -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
<?php endif; ?>

<!-- ============ Loading spinner overlay ============ -->
<div class="loading-overlay" id="loadingOverlay" aria-hidden="true">
    <div class="spinner"></div>
    <p class="loading-text">Please wait...</p>
</div>

<!-- ============ Delete confirmation modal ============ -->
<div class="modal-backdrop" id="confirmModal" aria-hidden="true">
    <div class="modal">
        <div class="modal-icon warning">
            <i class="fas fa-triangle-exclamation"></i>
        </div>
        <h3>Confirm Delete</h3>
        <p>Are you sure you want to delete this student?<br>This action cannot be undone.</p>
        <div class="modal-actions">
            <button type="button" class="btn btn-outline" id="cancelDelete">Cancel</button>
            <button type="button" class="btn btn-danger" id="confirmDelete">Yes, Delete</button>
        </div>
    </div>
</div>

<!-- Main JavaScript -->
<script src="assets/js/script.js"></script>
</body>
</html>
