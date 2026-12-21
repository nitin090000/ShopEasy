</main>
<footer class="site-footer text-center py-4 mt-5">
    <div class="container"><small>&copy; <?= date('Y') ?> ShopEasy &middot; BCA Final Year Project</small></div>
</footer>

<div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastBox"></div>
<button id="toTop" class="btn btn-primary rounded-circle shadow" aria-label="Back to top"><i class="bi bi-arrow-up"></i></button>

<div class="modal fade" id="confirmModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm"><div class="modal-content">
        <div class="modal-body text-center p-4">
            <i class="bi bi-exclamation-triangle text-warning display-5"></i>
            <h5 class="mt-2">Are you sure?</h5>
            <p class="text-muted mb-4" id="confirmText"></p>
            <button class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
            <button class="btn btn-danger" id="confirmYes">Yes, continue</button>
        </div>
    </div></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>
