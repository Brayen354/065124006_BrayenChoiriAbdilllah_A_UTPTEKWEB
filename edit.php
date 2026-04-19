<?php 
require_once 'database.php';
$db = new Database();

$id = $_GET['id'] ?? header("Location: index.php");
$item = $db->getProduct($id);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($db->updateProduct($id, $_POST['nama'], $_POST['merk'], $_POST['harga'], $_POST['kategori'])) {
        header("Location: index.php");
        exit();
    }
}
require_once 'layout/web_header.php'; 
?>

<div class="container vh-100 d-flex align-items-center justify-content-center">
    <div class="card shadow-lg border-0 rounded-4 bg-body-tertiary w-100" style="max-width: 500px;">
        <div class="card-body p-5 text-center">
            <h3 class="fw-bold mb-4 text-warning">Perbarui Produk</h3>
            <form method="POST">
                <div class="form-floating mb-3 text-start">
                    <input type="text" class="form-control rounded-3" name="nama" value="<?= htmlspecialchars($item['nama_produk']) ?>" required>
                    <label>Nama Produk</label>
                </div>
                <div class="form-floating mb-3 text-start">
                    <input type="text" class="form-control rounded-3" name="merk" value="<?= htmlspecialchars($item['merk']) ?>" required>
                    <label>Merk</label>
                </div>
                <div class="row g-2 mb-4 text-start">
                    <div class="col-7">
                        <div class="form-floating">
                            <input type="number" class="form-control rounded-3" name="harga" value="<?= $item['harga'] ?>" required>
                            <label>Harga (Rp)</label>
                        </div>
                    </div>
                    <div class="col-5">
                        <div class="form-floating">
                            <select class="form-select rounded-3" name="kategori">
                                <?php foreach(['Earphone', 'Headphone', 'Speaker'] as $cat): ?>
                                    <option value="<?= $cat ?>" <?= $item['kategori'] == $cat ? 'selected' : '' ?>><?= $cat ?></option>
                                <?php endforeach; ?>
                            </select>
                            <label>Kategori</label>
                        </div>
                    </div>
                </div>
                <button class="btn btn-warning w-100 py-3 rounded-pill fw-bold shadow" type="submit">Update Produk</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'layout/web_footer.php' ?>