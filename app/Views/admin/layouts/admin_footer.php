<footer class="admin-footer">
            <p class="mb-0">&copy; <?= date('Y') ?> EMU Japan. Admin Panel v1.0</p>
        </footer>

    </div><!-- /.admin-main -->
</div><!-- /.admin-wrapper -->

<!-- Bootstrap 5 JS Bundle (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- SortableJS untuk Fitur Drag & Drop -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<!-- Script Sort Order Engine -->
<script src="<?= BASE_URL ?>public/assets/js/admin/quiz-categoriess.js?v=<?= time() ?>"></script>

<!-- Inject JS Dinamis -->
<?php if (!empty($scripts)): ?>
    <?php foreach ($scripts as $script): ?>
        <script src="<?= BASE_URL . 'public/assets/' . ltrim($script, '/') ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>

</body>
</html>