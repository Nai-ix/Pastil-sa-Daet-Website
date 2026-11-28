<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db/pastil_db.php';
require_once __DIR__ . '/../include/auth.php';

$active_page = 'admin-products.php';

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY display_order, id')->fetchAll();

$success_msg = '';
$error_msg   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name     = trim($_POST['product_name'] ?? '');
    $cat_id   = (int)($_POST['category_id'] ?? 0);
    $price    = (float)($_POST['price'] ?? 0);
    $desc     = trim($_POST['description'] ?? '');
    $avail    = isset($_POST['is_available']) ? 1 : 0;

    if ($name && $cat_id && $price > 0) {
        $image = '';
        if (!empty($_FILES['photo_file']['name']) && $_FILES['photo_file']['error'] === UPLOAD_ERR_OK) {
            $ext     = strtolower(pathinfo($_FILES['photo_file']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($ext, $allowed)) {
                $dir = __DIR__ . '/../assets/images/products/';
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $fname = 'prod_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (move_uploaded_file($_FILES['photo_file']['tmp_name'], $dir . $fname)) {
                    $image = '../assets/images/products/' . $fname;
                }
            }
        }

        $stmt = $pdo->prepare('INSERT INTO products (category_id, name, description, price, image, is_available)
                                VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$cat_id, $name, $desc, $price, $image, $avail]);
        $success_msg = 'Product "' . htmlspecialchars($name) . '" added successfully!';
    } else {
        $error_msg = 'Please fill in all required fields (name, category, price).';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_id'])) {
    $tid = (int)$_POST['toggle_id'];
    $pdo->prepare('UPDATE products SET is_available = NOT is_available WHERE id = ?')->execute([$tid]);
    header('Location: admin-products.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $did = (int)$_POST['delete_id'];
    $row = $pdo->prepare('SELECT image FROM products WHERE id = ?');
    $row->execute([$did]);
    $row = $row->fetch();
    if ($row && $row['image'] && str_starts_with($row['image'], '../')) {
        $path = __DIR__ . '/' . $row['image'];
        if (file_exists($path)) @unlink($path);
    }
    $pdo->prepare('DELETE FROM products WHERE id = ?')->execute([$did]);
    header('Location: admin-products.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_edit'])) {
    $eid   = (int)$_POST['edit_id'];
    $ename = trim($_POST['edit_name'] ?? '');
    $ecat  = (int)($_POST['edit_category'] ?? 0);
    $epx   = (float)($_POST['edit_price'] ?? 0);
    $edesc = trim($_POST['edit_description'] ?? '');
    $eavl  = isset($_POST['edit_available']) ? 1 : 0;

    if ($ename && $ecat && $epx > 0) {
        $image_sql = '';
        $params    = [$ename, $ecat, $edesc, $epx, $eavl, $eid];
        if (!empty($_FILES['edit_photo']['name']) && $_FILES['edit_photo']['error'] === UPLOAD_ERR_OK) {
            $ext     = strtolower(pathinfo($_FILES['edit_photo']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp'];
            if (in_array($ext, $allowed)) {
                $dir = __DIR__ . '/../assets/images/products/';
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $fname = 'prod_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                if (move_uploaded_file($_FILES['edit_photo']['tmp_name'], $dir . $fname)) {
                    $image_sql = ', image = ?';
                    array_splice($params, 5, 0, ['../assets/images/products/' . $fname]);
                }
            }
        }
        $pdo->prepare("UPDATE products SET name=?, category_id=?, description=?, price=?, is_available=?{$image_sql} WHERE id=?")
            ->execute($params);
        $success_msg = 'Product updated.';
    } else {
        $error_msg = 'Please fill in all required fields.';
    }
}

$products = $pdo->query("
    SELECT p.id, p.name, c.name AS category, p.price, p.is_available, p.image, p.description, p.category_id
    FROM products p
    LEFT JOIN categories c ON c.id = p.category_id
    ORDER BY p.id DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pastil sa Daet – Products</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/styles/admin.css?v=<?= time() ?>">
</head>
<body class="d-flex">

<?php include '../include/aside.php'; ?>

<div class="admin-main overflow-hidden">
    <header class="admin-topbar d-flex align-items-center gap-3">
        <button class="sidebar-toggler d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-label="Open menu">
            <span></span><span></span><span></span>
        </button>
        <div>
            <h1 class="admin-page-title">Products</h1>
            <p class="admin-page-subtitle">Manage what customers can order</p>
        </div>
        <div class="d-flex align-items-center gap-2 ms-auto">
            <div class="admin-search-wrap d-none d-sm-block">
                <input type="text" id="productSearch" class="admin-search-input" placeholder="Search..." data-filter>
            </div>
            <div class="user-avatar-circle">A</div>
        </div>
    </header>

    <main class="flex-grow-1 overflow-auto p-3 p-md-4">

        <?php if ($success_msg): ?>
        <div class="alert border-0 rounded-3 d-flex align-items-center gap-2 mb-3 flash-success">
            ✅ <?= $success_msg ?>
        </div>
        <?php endif; ?>
        <?php if ($error_msg): ?>
        <div class="alert border-0 rounded-3 d-flex align-items-center gap-2 mb-3 flash-error">
            ⚠️ <?= htmlspecialchars($error_msg) ?>
        </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="panel-title">
                All products (<?= count($products) ?>)
            </h2>
            <button class="btn-brand-red" data-bs-toggle="modal" data-bs-target="#addModal">
                + Add new product
            </button>
        </div>

        <div class="admin-card">
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Product</th>
                            <th class="d-none d-sm-table-cell">Category</th>
                            <th>Price</th>
                            <th>Available</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="productTableBody">
                        <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No products yet. Add one!</td>
                        </tr>
                        <?php endif; ?>
                        <?php foreach ($products as $prod): ?>
                        <tr class="product-row" data-name="<?= htmlspecialchars(strtolower($prod['name'])) ?>">
                            <td>
                                <?php if ($prod['image']): ?>
                                <img src="<?= htmlspecialchars($prod['image']) ?>"
                                     alt="<?= htmlspecialchars($prod['name']) ?>"
                                     class="thumb-cell"
                                     onerror="this.src='../assets/images/logo.png'">
                                <?php else: ?>
                                <div class="thumb-cell thumb-empty d-flex align-items-center justify-content-center">
                                    <span class="thumb-empty-text">No<br>photo</span>
                                </div>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= htmlspecialchars($prod['name']) ?></strong></td>
                            <td class="d-none d-sm-table-cell muted">
                                <?= htmlspecialchars($prod['category'] ?? '—') ?>
                            </td>
                            <td><strong>&#8369;<?= number_format((float)$prod['price'], 2) ?></strong></td>
                            <td>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="toggle_id" value="<?= (int)$prod['id'] ?>">
                                    <label class="switch">
                                        <input type="checkbox" <?= $prod['is_available'] ? 'checked' : '' ?> onchange="this.closest('form').submit()">
                                        <span class="slider"></span>
                                    </label>
                                </form>
                            </td>
                            <td>
                                <button class="btn-table-action"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editModal"
                                        data-id="<?= (int)$prod['id'] ?>"
                                        data-name="<?= htmlspecialchars($prod['name'], ENT_QUOTES) ?>"
                                        data-category="<?= (int)$prod['category_id'] ?>"
                                        data-price="<?= number_format((float)$prod['price'], 2, '.', '') ?>"
                                        data-desc="<?= htmlspecialchars($prod['description'] ?? '', ENT_QUOTES) ?>"
                                        data-avail="<?= (int)$prod['is_available'] ?>"
                                        data-img="<?= htmlspecialchars($prod['image'] ?? '', ENT_QUOTES) ?>">
                                    Edit
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 modal-soft">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title panel-title" id="addModalLabel">Add new product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold label-sm">Product photo</label>
                            <label class="drop-photo-box w-100" id="addDropBox">
                                <input type="file" name="photo_file" accept=".jpg,.jpeg,.png,.webp"
                                       class="visually-hidden" id="addPhotoInput"
                                       onchange="previewPhoto(this,'addPreview','addDropBox')">
                                <img id="addPreview" src="" alt="" class="photo-preview d-none">
                                <div id="addDropHint">
                                    <div class="drop-photo-title">Drop a photo here</div>
                                    <div class="drop-photo-sub">or browse files (JPG or PNG)</div>
                                </div>
                            </label>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold label-sm">Product name *</label>
                            <input type="text" name="product_name" class="form-control"
                                   placeholder="e.g. Pastil" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold label-sm">Category *</label>
                            <select name="category_id" class="form-select" required>
                                <option value="" disabled selected>Select a category</option>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int)$cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label fw-semibold label-sm">Price (&#8369;) *</label>
                            <input type="number" step="0.50" name="price" class="form-control"
                                   placeholder="0.00" min="0" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold label-sm">Description</label>
                            <textarea name="description" class="form-control" rows="3"
                                      placeholder="Our signature dish and best seller."></textarea>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center justify-content-between p-3 rounded-3 setting-box">
                                <div>
                                    <div class="fw-semibold label-sm">Available for ordering</div>
                                    <div class="hint-text">Customers can order this item</div>
                                </div>
                                <label class="switch">
                                    <input type="checkbox" name="is_available" checked>
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 gap-2">
                    <button type="button" class="btn-outline-pill btn-pill-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_product" class="btn-brand-red btn-gradient-red">Save product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 border-0 modal-soft">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="edit_id" id="editId">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title panel-title">Edit product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-5">
                            <label class="form-label fw-semibold label-sm">Product photo</label>
                            <div class="position-relative">
                                <img id="editCurrentImg" src="" alt=""
                                     class="photo-current"
                                     onerror="this.src='../assets/images/logo.png'">
                                <label class="btn-table-action mt-2 d-inline-block">
                                    <input type="file" name="edit_photo" accept=".jpg,.jpeg,.png,.webp"
                                           class="visually-hidden"
                                           onchange="previewPhoto(this,'editPreview','')">
                                    Replace photo
                                </label>
                                <img id="editPreview" src="" alt="" class="photo-preview-edit d-none">
                            </div>
                        </div>
                        <div class="col-12 col-md-7">
                            <div class="mb-3">
                                <label class="form-label fw-semibold label-sm">Product name *</label>
                                <input type="text" name="edit_name" id="editName" class="form-control" required>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-7">
                                    <label class="form-label fw-semibold label-sm">Category *</label>
                                    <select name="edit_category" id="editCategory" class="form-select" required>
                                        <?php foreach ($categories as $cat): ?>
                                        <option value="<?= (int)$cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-5">
                                    <label class="form-label fw-semibold label-sm">Price (&#8369;) *</label>
                                    <input type="number" step="0.50" name="edit_price" id="editPrice"
                                           class="form-control" placeholder="0.00" min="0" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold label-sm">Description</label>
                                <textarea name="edit_description" id="editDescription" class="form-control" rows="3"
                                          placeholder="Our signature dish and best seller."></textarea>
                            </div>
                            <div class="d-flex align-items-center justify-content-between p-3 rounded-3 mb-3 setting-box">
                                <div class="fw-semibold label-sm">Available for ordering</div>
                                <label class="switch">
                                    <input type="checkbox" name="edit_available" id="editAvailable">
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 gap-2 flex-wrap">
                    <button type="button" class="btn-outline-pill btn-pill-sm is-danger"
                            onclick="confirmDeleteProduct(document.getElementById('editId').value)">
                        Delete product
                    </button>
                    <button type="button" class="btn-outline-pill btn-pill-sm ms-auto" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="save_edit" class="btn-brand-red btn-gradient-red">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<form method="POST" id="deleteProductForm" class="d-none">
    <input type="hidden" name="delete_id" id="deleteProductId">
</form>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('editModal').addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    document.getElementById('editId').value          = btn.dataset.id;
    document.getElementById('editName').value        = btn.dataset.name;
    document.getElementById('editCategory').value    = btn.dataset.category;
    document.getElementById('editPrice').value       = btn.dataset.price;
    document.getElementById('editDescription').value = btn.dataset.desc;
    document.getElementById('editAvailable').checked = btn.dataset.avail === '1';
    const img = document.getElementById('editCurrentImg');
    img.src = btn.dataset.img || '../assets/images/logo.png';
    document.getElementById('editPreview').classList.add('d-none');
});

function previewPhoto(input, previewId, dropBoxId) {
    const file = input.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        const preview = document.getElementById(previewId);
        preview.src = e.target.result;
        preview.classList.remove('d-none');
        if (dropBoxId) {
            document.getElementById('addDropHint').classList.add('d-none');
        }
    };
    reader.readAsDataURL(file);
}

function confirmDeleteProduct(id) {
    if (confirm('Delete this product? This cannot be undone.')) {
        document.getElementById('deleteProductId').value = id;
        document.getElementById('deleteProductForm').submit();
    }
}

document.getElementById('productSearch')?.addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.product-row').forEach(row => {
        row.classList.toggle('d-none', !row.dataset.name.includes(q));
    });
});
</script>
</body>
</html>
