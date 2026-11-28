<?php
$currentPage = 'products';
$pageTitle = 'Product Management';
$baseUrl = '../../';
require_once __DIR__ . '/../../config/db_con.php';
$categories = [];
$rCat = $conn->query("SELECT id, name FROM categories ORDER BY id ASC");
if ($rCat) { while ($c = $rCat->fetch_assoc()) $categories[] = $c; }
$products = [];
if ($conn) {
    $res = $conn->query("SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id ASC");
    if ($res) { while ($row = $res->fetch_assoc()) $products[] = $row; }
}
$totalCount = count($products);
require_once __DIR__ . '/../includes/header.php';
?>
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
<div class="product-toolbar-card">
    <div class="toolbar-left-filters">
        <div class="search-input-box"><i class="bi bi-search"></i><input type="text" id="prodSearch" placeholder="Search products..." onkeyup="filterProducts()" autocomplete="off"></div>
        <select id="catFilter" class="select-filter-custom" onchange="filterProducts()">
            <option value="">All categories</option>
            <?php foreach ($categories as $cat): ?><option value="<?= htmlspecialchars($cat['name']) ?>"><?= htmlspecialchars($cat['name']) ?></option><?php endforeach; ?>
        </select>
        <select id="statusFilter" class="select-filter-custom" onchange="filterProducts()">
            <option value="">All status</option><option value="Active">Active</option><option value="Inactive">Inactive</option><option value="Low Stock">Low Stock</option><option value="Out of Stock">Out of Stock</option>
        </select>
    </div>
    <button type="button" class="btn-add-product-teal" onclick="openAddModal()"><i class="bi bi-plus-lg"></i> Add Product</button>
</div>
<div class="product-table-card">
<div class="product-table-wrapper">
<table class="product-table" id="productsTable">
<thead><tr>
    <th style="width:110px;">PRODUCT ID</th>
    <th style="min-width:240px;">PRODUCT</th>
    <th style="min-width:140px;">CATEGORY</th>
    <th style="width:110px;">PRICE</th>
    <th style="width:120px;">STOCK</th>
    <th style="width:110px;">STATUS</th>
    <th style="width:130px;text-align:right;">ACTIONS</th>
</tr></thead>
<tbody>
<?php if (empty($products)): ?>
<tr id="emptyRow"><td colspan="7" style="text-align:center;padding:40px;color:#94a3b8;">No products found.</td></tr>
<?php else: foreach ($products as $p):
    $pCode = sprintf('P%03d', $p['id']);
    $stockNum = (int)$p['stock'];
    $stockType = 'normal';
    if ($stockNum === 0) $stockType = 'out';
    elseif ($stockNum <= 5) $stockType = 'low';
    $imgSrc = !empty($p['image']) ? $p['image'] : '';
    if ($imgSrc && !str_starts_with($imgSrc, 'http') && !str_starts_with($imgSrc, '/') && !str_starts_with($imgSrc, '../')) {
        $imgSrc = $baseUrl . $imgSrc;
    }
    $catEmoji = [1 => '🐟', 2 => '🌿', 3 => '🍤', 4 => '⚙️', 5 => '🏰', 6 => '💧'][$p['category_id']] ?? '📦';
    $pJson = htmlspecialchars(json_encode([
        'id'=>(int)$p['id'],'code'=>$pCode,'name'=>$p['name'],
        'category_id'=>(int)$p['category_id'],'category_name'=>$p['category_name']??'Uncategorized',
        'price'=>(float)$p['price'],'stock'=>$stockNum,'status'=>$p['status'],
        'image'=>$p['image']??'','image_url'=>$imgSrc,'emoji'=>$catEmoji,'description'=>$p['description']??''
    ], JSON_HEX_APOS|JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8');
?>
<tr class="prod-row <?= $p['status']!=='Active'?'row-inactive':'' ?>" id="prod-row-<?= $p['id'] ?>" data-id="<?= $p['id'] ?>" data-name="<?= htmlspecialchars(strtolower($p['name'])) ?>" data-category="<?= htmlspecialchars($p['category_name']??'') ?>" data-status="<?= htmlspecialchars($p['status']) ?>" data-stock-type="<?= $stockType ?>">
    <td><span class="prod-code-text"><?= $pCode ?></span></td>
    <td><div class="prod-info-cell">
        <?php if ($imgSrc): ?>
        <div class="prod-thumb-container" onclick='viewProduct(<?= $pJson ?>)'><img src="<?= htmlspecialchars($imgSrc) ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy" onerror="this.src='<?= $baseUrl ?>assets/images/logo/logo.png'"></div>
        <?php else: ?>
        <div class="prod-thumb-container prod-thumb-emoji" onclick='viewProduct(<?= $pJson ?>)'><span><?= $catEmoji ?></span></div>
        <?php endif; ?>
        <a href="javascript:void(0)" class="prod-title-link" onclick='viewProduct(<?= $pJson ?>)'><?= htmlspecialchars($p['name']) ?></a>
    </div></td>
    <td><span class="prod-cat-text"><?= htmlspecialchars($p['category_name']??'Uncategorized') ?></span></td>
    <td><span class="prod-price-text">&#8369;<?= number_format($p['price'],2) ?></span></td>
    <td><div class="prod-stock-wrap"><span><?= $stockNum ?></span><?php if($stockType==='out'): ?><span class="badge-stock-pill badge-stock-out">Out</span><?php elseif($stockType==='low'): ?><span class="badge-stock-pill badge-stock-low">Low</span><?php endif; ?></div></td>
    <td><span class="prod-status-pill status-pill-el <?= $p['status']==='Active'?'prod-status-active':'prod-status-inactive' ?>"><?= htmlspecialchars($p['status']) ?></span></td>
    <td><div class="prod-actions-group" style="justify-content:flex-end;">
        <button type="button" class="action-btn-circle btn-act-edit" title="Edit" onclick='openEditModal(<?= $pJson ?>)'><i class="bi bi-pencil"></i></button>
        <button type="button" class="action-btn-circle btn-act-toggle <?= $p['status']!=='Active'?'is-hidden':'' ?>" id="vis-btn-<?= $p['id'] ?>" title="<?= $p['status']==='Active'?'Hide':'Show' ?>" onclick="toggleProductStatus(<?= $p['id'] ?>,this)"><i class="bi <?= $p['status']==='Active'?'bi-eye':'bi-eye-slash' ?>"></i></button>
        <button type="button" class="action-btn-circle btn-act-delete" title="Delete" onclick="confirmDeleteProd(<?= $p['id'] ?>,'<?= htmlspecialchars(addslashes($p['name'])) ?>','<?= $pCode ?>')"><i class="bi bi-trash"></i></button>
    </div></td>
</tr>
<?php endforeach; endif; ?>
<tr id="noResultsRow" style="display:none;"><td colspan="7" style="text-align:center;padding:40px;color:#94a3b8;"><i class="bi bi-search" style="font-size:1.5rem;display:block;margin-bottom:8px;opacity:0.5;"></i>No products match your filters.</td></tr>
</tbody>
</table>
</div>
<div class="product-table-footer">
    <span id="productCountLabel"><?= $totalCount ?> product(s)</span>
    <span style="font-size:0.8rem;color:#94a3b8;">Nasugbu Aquatica Inventory</span>
</div>
</div>

<!-- Modal: View Product -->
<div class="modal-overlay" id="viewProductModal">
    <div class="modal-card" style="max-width:520px;">
        <div class="modal-header">
            <h3><i class="bi bi-box-seam me-2"></i> Product Details</h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('viewProductModal')">&times;</button>
        </div>
        <div class="modal-body" id="viewProductBody" style="padding:24px;">
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-adm btn-adm-secondary" onclick="closeModal('viewProductModal')">Close</button>
            <button type="button" class="btn-adm btn-adm-primary" id="viewToEditBtn">Edit Product</button>
        </div>
    </div>
</div>

<!-- Modal: Add Product -->
<div class="modal-overlay" id="addProductModal">
    <div class="modal-card" style="max-width:560px;">
        <div class="modal-header">
            <h3><i class="bi bi-plus-circle me-2"></i> Add New Product</h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('addProductModal')">&times;</button>
        </div>
        <form action="process/add_product.php" method="POST" enctype="multipart/form-data" id="addProductForm">
            <div class="modal-body">
                <div class="form-group-adm">
                    <label>Product Name *</label>
                    <input type="text" name="name" class="form-control-adm" required placeholder="e.g. Halfmoon Betta">
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div class="form-group-adm">
                        <label>Category *</label>
                        <select name="category_id" class="form-control-adm" required>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group-adm">
                        <label>Price (&#8369;) *</label>
                        <input type="number" step="0.01" name="price" class="form-control-adm" required placeholder="0.00">
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div class="form-group-adm">
                        <label>Stock Count *</label>
                        <input type="number" name="stock" class="form-control-adm" required value="0" min="0">
                    </div>
                    <div class="form-group-adm">
                        <label>Status</label>
                        <select name="status" class="form-control-adm">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="form-group-adm">
                    <label>Product Image</label>
                    <input type="file" name="image_file" class="form-control-adm" accept="image/*" onchange="previewImg(this,'addImgPreview')">
                    <div class="img-preview-box"><img id="addImgPreview"><span class="img-preview-placeholder">No image</span></div>
                </div>
                <div class="form-group-adm">
                    <label>Description</label>
                    <textarea name="description" class="form-control-adm" rows="3" placeholder="Product description..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-adm btn-adm-secondary" onclick="closeModal('addProductModal')">Cancel</button>
                <button type="submit" class="btn-adm btn-adm-primary">Add Product</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Product -->
<div class="modal-overlay" id="editProductModal">
    <div class="modal-card" style="max-width:560px;">
        <div class="modal-header">
            <h3><i class="bi bi-pencil-square me-2"></i> Edit Product</h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('editProductModal')">&times;</button>
        </div>
        <form action="process/edit_product.php" method="POST" enctype="multipart/form-data" id="editProductForm">
            <input type="hidden" name="id" id="editProdId">
            <div class="modal-body">
                <div class="form-group-adm">
                    <label>Product Name *</label>
                    <input type="text" name="name" id="editProdName" class="form-control-adm" required>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div class="form-group-adm">
                        <label>Category *</label>
                        <select name="category_id" id="editProdCategory" class="form-control-adm" required>
                            <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group-adm">
                        <label>Price (&#8369;) *</label>
                        <input type="number" step="0.01" name="price" id="editProdPrice" class="form-control-adm" required>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div class="form-group-adm">
                        <label>Stock Count *</label>
                        <input type="number" name="stock" id="editProdStock" class="form-control-adm" required min="0">
                    </div>
                    <div class="form-group-adm">
                        <label>Status</label>
                        <select name="status" id="editProdStatus" class="form-control-adm">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="form-group-adm">
                    <label>Replace Image</label>
                    <input type="hidden" name="image" id="editProdImage">
                    <input type="file" name="image_file" class="form-control-adm" accept="image/*" onchange="previewImg(this,'editImgPreview')">
                    <div class="img-preview-box"><img id="editImgPreview"><span class="img-preview-placeholder">Current image</span></div>
                </div>
                <div class="form-group-adm">
                    <label>Description</label>
                    <textarea name="description" id="editProdDesc" class="form-control-adm" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-adm btn-adm-secondary" onclick="closeModal('editProductModal')">Cancel</button>
                <button type="submit" class="btn-adm btn-adm-primary">Update Product</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Delete Confirmation -->
<div class="modal-overlay" id="deleteProductModal">
    <div class="modal-card" style="max-width:440px;">
        <div class="modal-header" style="background:#dc2626;">
            <h3><i class="bi bi-trash-fill me-2"></i> Delete Product</h3>
            <button type="button" class="modal-close-btn" onclick="closeModal('deleteProductModal')">&times;</button>
        </div>
        <form action="process/delete_product.php" method="POST" id="deleteProductForm">
            <input type="hidden" name="id" id="delProdId">
            <div class="modal-body" style="text-align:center;padding:28px 20px;">
                <div style="width:56px;height:56px;background:#fee2e2;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;margin-bottom:16px;">
                    <i class="bi bi-trash" style="font-size:1.5rem;color:#dc2626;"></i>
                </div>
                <p style="font-size:1.05rem;color:#1e293b;margin:0 0 6px;">Delete <b id="delProdName"></b>?</p>
                <p style="font-size:0.82rem;color:#64748b;margin:0;">Products with order history will be archived instead of permanently deleted.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-adm btn-adm-secondary" onclick="closeModal('deleteProductModal')">Cancel</button>
                <button type="submit" class="btn-adm btn-adm-danger">Yes, Delete</button>
            </div>
        </form>
    </div>
</div>

<script>
/* ── Toast Helper ─────────────────────────── */
function showToast(msg, type) {
    const c = document.getElementById('toastContainer');
    const t = document.createElement('div');
    t.className = 'adm-toast toast-' + (type||'success');
    t.innerHTML = '<i class="bi ' + (type==='error'?'bi-x-circle-fill':'bi-check-circle-fill') + '"></i><span>' + msg + '</span>';
    c.appendChild(t);
    requestAnimationFrame(() => t.classList.add('show'));
    setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 400); }, 3500);
}

/* ── Image Preview ────────────────────────── */
function previewImg(inp, imgId) {
    const img = document.getElementById(imgId);
    const ph = img.nextElementSibling;
    if (inp.files && inp.files[0]) {
        const r = new FileReader();
        r.onload = e => { img.src = e.target.result; img.classList.add('has-src'); img.style.display='block'; if(ph) ph.style.display='none'; };
        r.readAsDataURL(inp.files[0]);
    }
}

/* ── Master Filter Function ───────────────── */
function filterProducts() {
    const q = document.getElementById('prodSearch').value.toLowerCase().trim();
    const cat = document.getElementById('catFilter').value;
    const st = document.getElementById('statusFilter').value;
    let visible = 0;
    document.querySelectorAll('#productsTable tbody .prod-row').forEach(row => {
        const name = row.dataset.name || '';
        const rCat = row.dataset.category || '';
        const rSt = row.dataset.status || '';
        const rStk = row.dataset.stockType || '';
        let show = true;
        if (q && !name.includes(q)) show = false;
        if (cat && rCat !== cat) show = false;
        if (st === 'Active' && rSt !== 'Active') show = false;
        if (st === 'Inactive' && rSt !== 'Inactive') show = false;
        if (st === 'Low Stock' && rStk !== 'low') show = false;
        if (st === 'Out of Stock' && rStk !== 'out') show = false;
        row.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    const nr = document.getElementById('noResultsRow');
    if (nr) nr.style.display = visible === 0 ? '' : 'none';
    const cl = document.getElementById('productCountLabel');
    if (cl) cl.textContent = visible + ' product(s)';
}

/* ── View Product Details ─────────────────── */
let currentViewProduct = null;
function viewProduct(p) {
    currentViewProduct = p;
    const body = document.getElementById('viewProductBody');
    const stClass = p.status === 'Active' ? 'prod-status-active' : 'prod-status-inactive';
    let stockBadge = '';
    if (p.stock === 0) stockBadge = ' <span class="badge-stock-pill badge-stock-out">Out of Stock</span>';
    else if (p.stock <= 5) stockBadge = ' <span class="badge-stock-pill badge-stock-low">Low Stock</span>';
    const thumbHtml = p.image_url
        ? '<img src="' + p.image_url + '" style="width:120px;height:120px;object-fit:cover;border-radius:14px;border:1px solid #e2e8f0;box-shadow:0 4px 12px rgba(0,0,0,0.06);" onerror="this.src=\'../../assets/images/logo/logo.png\'">'
        : '<div style="width:120px;height:120px;border-radius:14px;background:linear-gradient(135deg,#dbeafe,#bfdbfe);display:inline-flex;align-items:center;justify-content:center;font-size:3.2rem;box-shadow:0 4px 12px rgba(0,0,0,0.06);">' + p.emoji + '</div>';
    body.innerHTML = '<div style="text-align:center;margin-bottom:18px;">' + thumbHtml + '</div>' +
        '<h4 class="view-prod-title" style="font-size:1.1rem;font-weight:700;margin:0 0 4px;text-align:center;">' + p.name + '</h4>' +
        '<p style="text-align:center;margin:0 0 16px;"><span class="prod-status-pill ' + stClass + '">' + p.status + '</span></p>' +
        '<div class="modal-summary-box" style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:0.88rem;">' +
        '<div><strong style="font-size:0.78rem;display:block;margin-bottom:2px;">Product ID</strong>' + p.code + '</div>' +
        '<div><strong style="font-size:0.78rem;display:block;margin-bottom:2px;">Category</strong>' + p.category_name + '</div>' +
        '<div><strong style="font-size:0.78rem;display:block;margin-bottom:2px;">Price</strong>₱' + Number(p.price).toFixed(2) + '</div>' +
        '<div><strong style="font-size:0.78rem;display:block;margin-bottom:2px;">Stock</strong>' + p.stock + stockBadge + '</div>' +
        '</div>' +
        (p.description ? '<div style="margin-top:14px;"><strong style="font-size:0.78rem;display:block;margin-bottom:4px;">Description</strong><p class="view-prod-desc" style="font-size:0.88rem;line-height:1.5;margin:0;">' + p.description + '</p></div>' : '');
    document.getElementById('viewToEditBtn').onclick = function() { closeModal('viewProductModal'); openEditModal(p); };
    openModal('viewProductModal');
}

/* ── Open Add Modal ───────────────────────── */
function openAddModal() {
    document.getElementById('addProductForm').reset();
    const img = document.getElementById('addImgPreview');
    if (img) { img.src = ''; img.classList.remove('has-src'); img.style.display='none'; }
    const ph = img ? img.nextElementSibling : null;
    if (ph) ph.style.display = '';
    openModal('addProductModal');
}

/* ── Open Edit Modal ──────────────────────── */
function openEditModal(p) {
    document.getElementById('editProdId').value = p.id;
    document.getElementById('editProdName').value = p.name;
    document.getElementById('editProdCategory').value = p.category_id;
    document.getElementById('editProdPrice').value = p.price;
    document.getElementById('editProdStock').value = p.stock;
    document.getElementById('editProdStatus').value = p.status;
    document.getElementById('editProdImage').value = p.image || '';
    document.getElementById('editProdDesc').value = p.description || '';
    const img = document.getElementById('editImgPreview');
    const ph = img ? img.nextElementSibling : null;
    if (p.image_url) {
        img.src = p.image_url; img.classList.add('has-src'); img.style.display='block';
        if (ph) ph.style.display = 'none';
    } else {
        img.src = ''; img.classList.remove('has-src'); img.style.display='none';
        if (ph) ph.style.display = '';
    }
    openModal('editProductModal');
}

/* ── Toggle Product Status (AJAX) ─────────── */
function toggleProductStatus(id, btn) {
    btn.disabled = true;
    const fd = new FormData();
    fd.append('id', id);
    fetch('process/toggle_status.php', {
        method: 'POST', body: fd,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        btn.disabled = false;
        if (data.success) {
            showToast(data.message, 'success');
            const row = document.getElementById('prod-row-' + id);
            if (row) {
                row.dataset.status = data.new_status;
                if (data.new_status === 'Active') {
                    row.classList.remove('row-inactive');
                    btn.classList.remove('is-hidden');
                    btn.title = 'Hide';
                    btn.querySelector('i').className = 'bi bi-eye';
                } else {
                    row.classList.add('row-inactive');
                    btn.classList.add('is-hidden');
                    btn.title = 'Show';
                    btn.querySelector('i').className = 'bi bi-eye-slash';
                }
                const pill = row.querySelector('.status-pill-el');
                if (pill) {
                    pill.textContent = data.new_status;
                    pill.className = 'prod-status-pill status-pill-el ' + (data.new_status === 'Active' ? 'prod-status-active' : 'prod-status-inactive');
                }
            }
            filterProducts();
        } else {
            showToast(data.message || 'Error toggling status', 'error');
        }
    })
    .catch(() => { btn.disabled = false; showToast('Network error', 'error'); });
}

/* ── Confirm Delete ───────────────────────── */
function confirmDeleteProd(id, name, code) {
    document.getElementById('delProdId').value = id;
    document.getElementById('delProdName').textContent = name + ' (' + code + ')';
    openModal('deleteProductModal');
}
</script>


<!-- Toast Container -->
<div class="adm-toast-container" id="toastContainer"></div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

