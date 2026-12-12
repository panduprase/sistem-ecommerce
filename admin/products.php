<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
verify_csrf();

$uploadDir = __DIR__ . '/../uploads/products/';
$uploadWebPath = 'uploads/products/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

function remove_product_image(?string $image): void {
    if (!$image || !str_starts_with($image, 'uploads/products/')) return;
    $path = dirname(__DIR__) . '/' . $image;
    if (is_file($path)) unlink($path);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'save';
    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'delete') {
        $stmt = db()->prepare('SELECT image FROM products WHERE id = ?');
        $stmt->execute([$id]);
        remove_product_image($stmt->fetchColumn() ?: null);
        db()->prepare('DELETE FROM products WHERE id = ?')->execute([$id]);
        flash('success', 'Produk berhasil dihapus.');
        redirect('/admin/products.php');
    }

    $name = trim($_POST['name'] ?? '');
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));
    $categoryId = (int)($_POST['category_id'] ?? 0) ?: null;
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $isActive = (int)($_POST['is_active'] ?? 1);

    if ($name === '' || $price < 0 || $stock < 0) {
        flash('error', 'Nama, harga, atau stok produk tidak valid.');
        redirect('/admin/products.php' . ($id ? '?edit=' . $id : ''));
    }

    $stmt = db()->prepare('SELECT image FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $oldImage = $id ? ($stmt->fetchColumn() ?: null) : null;
    $imagePath = $oldImage;

    if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            flash('error', 'Upload foto gagal. Coba pilih foto lagi.');
            redirect('/admin/products.php' . ($id ? '?edit=' . $id : ''));
        }
        if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            flash('error', 'Ukuran foto maksimal 5 MB.');
            redirect('/admin/products.php' . ($id ? '?edit=' . $id : ''));
        }
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES['image']['tmp_name']);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!isset($allowed[$mime])) {
            flash('error', 'Format foto harus JPG, PNG, atau WEBP.');
            redirect('/admin/products.php' . ($id ? '?edit=' . $id : ''));
        }
        $fileName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
            flash('error', 'Foto tidak bisa disimpan. Periksa izin folder uploads.');
            redirect('/admin/products.php' . ($id ? '?edit=' . $id : ''));
        }
        $imagePath = $uploadWebPath . $fileName;
        remove_product_image($oldImage);
    }

    if ($id) {
        $data = [$categoryId, $name, $slug, $description, $price, $stock, $imagePath, $isActive, $id];
        db()->prepare('UPDATE products SET category_id=?, name=?, slug=?, description=?, price=?, stock=?, image=?, is_active=? WHERE id=?')->execute($data);
    } else {
        $data = [$categoryId, $name, $slug, $description, $price, $stock, $imagePath, $isActive];
        db()->prepare('INSERT INTO products(category_id,name,slug,description,price,stock,image,is_active) VALUES(?,?,?,?,?,?,?,?)')->execute($data);
    }
    flash('success', 'Produk berhasil disimpan.');
    redirect('/admin/products.php');
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = db()->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch() ?: null;
}
$products = db()->query('SELECT p.*, c.name AS category FROM products p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.created_at DESC')->fetchAll();
$cats = db()->query('SELECT * FROM categories ORDER BY name')->fetchAll();
$pageTitle = 'Kelola Produk';
require __DIR__ . '/_header.php';
?>
<div class="admin-page-heading">
    <div><span class="eyebrow">MANAJEMEN TOKO</span><h1>Kelola Produk &amp; Stok</h1><p class="muted">Tambah produk, atur harga, dan pantau persediaan toko.</p></div>
    <a class="btn dark" href="<?= BASE_URL ?>/products.php" target="_blank">Lihat Katalog</a>
</div>

<section class="panel product-form-panel">
    <div class="panel-heading"><div><h2><?= $edit ? 'Edit Produk' : 'Tambah Produk Baru' ?></h2><p class="muted">Lengkapi informasi produk di bawah ini.</p></div><?php if ($edit): ?><a class="text-link" href="products.php">+ Produk baru</a><?php endif; ?></div>
    <form method="post" enctype="multipart/form-data" class="product-admin-form">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
        <div class="form-field"><label for="name">Nama produk <span>*</span></label><input id="name" name="name" required maxlength="180" placeholder="Contoh: Kaos PanzShop" value="<?= e($edit['name'] ?? '') ?>"></div>
        <div class="form-field"><label for="category_id">Kategori</label><select id="category_id" name="category_id"><option value="">Tanpa kategori</option><?php foreach ($cats as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (int)($edit['category_id'] ?? 0) === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
        <div class="form-field"><label for="price">Harga (Rp) <span>*</span></label><input id="price" type="number" min="0" step="1" name="price" required placeholder="150000" value="<?= e((string)($edit['price'] ?? '')) ?>"></div>
        <div class="form-field"><label for="stock">Stok <span>*</span></label><input id="stock" type="number" min="0" step="1" name="stock" required placeholder="10" value="<?= e((string)($edit['stock'] ?? 0)) ?>"></div>
        <div class="form-field full-width"><label for="description">Deskripsi produk</label><textarea id="description" name="description" rows="4" placeholder="Jelaskan detail, ukuran, warna, atau keunggulan produk..."><?= e($edit['description'] ?? '') ?></textarea></div>
        <div class="form-field full-width"><label>Foto produk</label><div class="upload-layout">
            <div class="image-preview" id="imagePreview"><?php if (!empty($edit['image'])): ?><img src="<?= e(product_image_url($edit['image'])) ?>" alt="Preview produk"><?php else: ?><div class="upload-placeholder"><span class="upload-icon">↑</span><strong>Preview foto produk</strong><small>Foto akan tampil di sini</small></div><?php endif; ?></div>
            <div class="upload-controls"><label class="upload-button" for="image">Pilih Foto dari Komputer</label><input class="visually-hidden" id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"><p class="muted">Format JPG, PNG, atau WEBP. Maksimal 5 MB.</p><p class="muted"><?php if ($edit && !empty($edit['image'])): ?>Biarkan kosong jika tidak ingin mengganti foto saat ini.<?php else: ?>Pilih foto produk agar tampil di katalog toko.<?php endif; ?></p></div>
        </div></div>
        <div class="form-field"><label for="is_active">Status produk</label><select id="is_active" name="is_active"><option value="1" <?= (int)($edit['is_active'] ?? 1) === 1 ? 'selected' : '' ?>>Aktif</option><option value="0" <?= (int)($edit['is_active'] ?? 1) === 0 ? 'selected' : '' ?>>Nonaktif</option></select></div>
        <div class="form-actions"><button class="btn" type="submit"><?= $edit ? 'Simpan Perubahan' : 'Simpan Produk' ?></button><?php if ($edit): ?><a class="btn-cancel" href="products.php">Batal</a><?php endif; ?></div>
    </form>
</section>

<div class="section-head admin-list-heading"><div><h2>Daftar Produk</h2><p class="muted"><?= count($products) ?> produk terdaftar</p></div></div>
<div class="table-wrap"><table class="admin-products-table"><thead><tr><th>Produk</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php foreach ($products as $p): ?><tr><td><div class="table-product"><?php if (!empty($p['image'])): ?><img src="<?= e(product_image_url($p['image'])) ?>" alt=""><?php else: ?><div class="table-no-image">Foto</div><?php endif; ?><div><strong><?= e($p['name']) ?></strong><small><?= e($p['category'] ?? 'Tanpa kategori') ?></small></div></div></td><td><?= rupiah($p['price']) ?></td><td><span class="stock-pill <?= (int)$p['stock'] <= 5 ? 'low-stock' : '' ?>"><?= (int)$p['stock'] ?> unit</span></td><td><span class="status-pill <?= $p['is_active'] ? 'active' : 'inactive' ?>"><?= $p['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td><td><div class="actions"><a class="btn dark" href="?edit=<?= (int)$p['id'] ?>">Edit</a><form method="post" onsubmit="return confirm('Yakin ingin menghapus produk ini?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn red" type="submit">Hapus</button></form></div></td></tr><?php endforeach; ?>
<?php if (!$products): ?><tr><td colspan="5" class="empty-state">Belum ada produk. Tambahkan produk pertama kamu melalui form di atas.</td></tr><?php endif; ?>
</tbody></table></div>
<script>
const imageInput = document.getElementById('image');
const preview = document.getElementById('imagePreview');
imageInput?.addEventListener('change', function () {
    const file = this.files?.[0];
    if (!file) return;
    if (file.size > 5 * 1024 * 1024) { alert('Ukuran foto maksimal 5 MB.'); this.value = ''; return; }
    const allowed = ['image/jpeg', 'image/png', 'image/webp'];
    if (!allowed.includes(file.type)) { alert('Pilih foto JPG, PNG, atau WEBP.'); this.value = ''; return; }
    const reader = new FileReader();
    reader.onload = event => { preview.innerHTML = ''; const img = document.createElement('img'); img.src = event.target.result; img.alt = 'Preview foto produk'; preview.appendChild(img); };
    reader.readAsDataURL(file);
});
</script>
<?php require __DIR__ . '/_footer.php'; ?>
