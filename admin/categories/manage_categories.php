<?php
$currentPage = 'categories';
$pageTitle = 'Categories';
$baseUrl = '../../';

require_once __DIR__ . '/../../config/db_con.php';

$categories = [];
if ($conn) {
    $res = $conn->query("SELECT c.*, COUNT(p.id) AS product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id ORDER BY c.id ASC");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $categories[] = $row;
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<div class="cat-toolbar">
    <span class="cat-count-label"><?= count($categories) ?> categor<?= count($categories) === 1 ? 'y' : 'ies' ?></span>
    <button type="button" class="btn-adm btn-adm-primary" onclick="openModal('addCategoryModal')">
        <i class="bi bi-plus-lg"></i> Add Category
    </button>
</div>

<?php if (isset($_SESSION['adm_success'])): ?>
    <div class="adm-alert-success">
        <i class="bi bi-check-circle-fill"></i><span><?= htmlspecialchars($_SESSION['adm_success']); unset($_SESSION['adm_success']); ?></span>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['adm_error'])): ?>
    <div class="adm-alert-error">
        <i class="bi bi-exclamation-triangle-fill"></i><span><?= htmlspecialchars($_SESSION['adm_error']); unset($_SESSION['adm_error']); ?></span>
    </div>
<?php endif; ?>

<div class="admin-card">
    <?php if (empty($categories)): ?>
        <div style="text-align:center;padding:52px 24px;color:#94a3b8;">
            <i class="bi bi-folder" style="font-size:2rem;margin-bottom:12px;opacity:0.5;"></i>
            <p style="font-size:0.95rem;margin:0;">No categories found. Click "+ Add Category" to create one.</p>
        </div>
    <?php else: ?>
        <div class="cat-grid">
            <?php foreach ($categories as $cat): ?>
                <div class="cat-card">
                    <button type="button" class="cat-delete-btn" title="Delete Category" onclick="confirmDeleteCat(<?= $cat['id'] ?>, '<?= htmlspecialchars(addslashes($cat['name'])) ?>')">
                        <i class="bi bi-trash"></i>
                    </button>
                    <div class="cat-card-top">
                        <div class="cat-card-icon">
                            <i class="bi <?= htmlspecialchars($cat['icon'] ?: 'bi-tag') ?>"></i>
                        </div>
                        <div class="cat-card-text">
                            <div class="cat-card-title"><?= htmlspecialchars($cat['name']) ?></div>
                            <div class="cat-card-desc"><?= htmlspecialchars($cat['description'] ?: 'No description provided') ?></div>
                        </div>
                    </div>
                    <span class="cat-count-badge"><?= (int)$cat['product_count'] ?> product<?= (int)$cat['product_count'] !== 1 ? 's' : '' ?></span>
                    <button type="button" class="cat-edit-btn" onclick="editCategory(<?= htmlspecialchars(json_encode($cat)) ?>)">
                        <i class="bi bi-pencil"></i> Edit
                    </button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Modal: Add Category -->
<div class="modal-overlay" id="addCategoryModal">
    <div class="modal-card">
        <div class="modal-header">
            <h3><i class="bi bi-folder-plus me-2"></i> Add New Category</h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('addCategoryModal')">&times;</button>
        </div>
        <form action="process/add_category.php" method="POST">
            <div class="modal-body">
                <div class="form-group-adm">
                    <label>Category Name *</label>
                    <input type="text" name="name" class="form-control-adm" placeholder="e.g. Coral Frags, Aquarium Heaters" required>
                </div>
                <div class="form-group-adm">
                    <label>Bootstrap Icon Class</label>
                    <input type="text" name="icon" class="form-control-adm" placeholder="e.g. bi-water, bi-flower1, bi-basket2" value="bi-tag">
                    <small style="color:#64748b;font-size:0.75rem;">Bootstrap icons like bi-water, bi-flower1, bi-gem, bi-droplet-half.</small>
                </div>
                <div class="form-group-adm">
                    <label>Description</label>
                    <textarea name="description" class="form-control-adm" rows="3" placeholder="Brief details about what goes in this category..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-adm btn-adm-secondary" onclick="closeModal('addCategoryModal')">Cancel</button>
                <button type="submit" class="btn-adm btn-adm-primary">Save Category</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Category -->
<div class="modal-overlay" id="editCategoryModal">
    <div class="modal-card">
        <div class="modal-header">
            <h3><i class="bi bi-pencil-square me-2"></i> Edit Category</h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('editCategoryModal')">&times;</button>
        </div>
        <form action="process/edit_category.php" method="POST">
            <input type="hidden" name="id" id="editCatId">
            <div class="modal-body">
                <div class="form-group-adm">
                    <label>Category Name *</label>
                    <input type="text" name="name" id="editCatName" class="form-control-adm" required>
                </div>
                <div class="form-group-adm">
                    <label>Bootstrap Icon Class</label>
                    <input type="text" name="icon" id="editCatIcon" class="form-control-adm">
                </div>
                <div class="form-group-adm">
                    <label>Description</label>
                    <textarea name="description" id="editCatDesc" class="form-control-adm" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-adm btn-adm-secondary" onclick="closeModal('editCategoryModal')">Cancel</button>
                <button type="submit" class="btn-adm btn-adm-primary">Update Category</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Delete Confirmation -->
<div class="modal-overlay" id="deleteCategoryModal">
    <div class="modal-card" style="max-width:440px;">
        <div class="modal-header" style="background:#dc2626;">
            <h3><i class="bi bi-exclamation-triangle-fill me-2"></i> Delete Category</h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('deleteCategoryModal')">&times;</button>
        </div>
        <form action="process/delete_category.php" method="POST">
            <input type="hidden" name="id" id="delCatId">
            <div class="modal-body" style="text-align:center;padding:28px 20px;">
                <p style="font-size:1.05rem;color:#1e293b;margin:0 0 10px;">Are you sure you want to delete <b id="delCatName"></b>?</p>
                <p style="font-size:0.85rem;color:#64748b;margin:0;">This action cannot be undone. Categories with active products cannot be deleted.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-adm btn-adm-secondary" onclick="closeModal('deleteCategoryModal')">Cancel</button>
                <button type="submit" class="btn-adm btn-adm-danger">Yes, Delete</button>
            </div>
        </form>
    </div>
</div>

<script>
function editCategory(cat) {
    document.getElementById('editCatId').value = cat.id;
    document.getElementById('editCatName').value = cat.name;
    document.getElementById('editCatIcon').value = cat.icon || 'bi-tag';
    document.getElementById('editCatDesc').value = cat.description || '';
    openModal('editCategoryModal');
}

function confirmDeleteCat(id, name) {
    document.getElementById('delCatId').value = id;
    document.getElementById('delCatName').textContent = name;
    openModal('deleteCategoryModal');
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
