<?php 
require_once 'database.php';
$db = new Database();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($db->insertProduct($_POST['nama'], $_POST['merk'], $_POST['harga'], $_POST['kategori'])) {
        header("Location: index.php");
        exit();
    }
}
require_once 'layout/web_header.php'; 
?>

<div class="container vh-100 d-flex align-items-center justify-content-center">
    <div class="card shadow-lg border-0 rounded-4 bg-body-tertiary w-100" style="max-width: 500px;">
        <div class="card-body p-5">
            <h3 class="fw-bold text-center mb-4 text-maroon">Tambah Koleksi Audio</h3>
            <form method="POST">
                <div class="form-floating mb-3">
                    <input type="text" class="form-control rounded-3" name="nama" placeholder="Nama Produk" required>
                    <label>Nama Produk</label>
                </div>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control rounded-3" name="merk" placeholder="Merk" required>
                    <label>Merk</label>
                </div>
                <div class="row g-2 mb-4">
                    <div class="col-7">
                        <div class="form-floating">
                            <input type="number" class="form-control rounded-3" name="harga" placeholder="Harga" required>
                            <label>Harga (Rp)</label>
                        </div>
                    </div>
                    <div class="col-5">
                        <div class="form-floating">
                            <select class="form-select rounded-3" name="kategori" required>
                                <option value="Earphone">Earphone</option>
                                <option value="Headphone">Headphone</option>
                                <option value="Speaker">Speaker</option>
                            </select>
                            <label>Kategori</label>
                        </div>
                    </div>
                </div>
                <button class="btn btn-primary w-100 py-3 rounded-pill fw-bold bg-maroon border-0 shadow" type="submit">Simpan Produk</button>
                <a href="index.php" class="btn btn-link w-100 text-secondary mt-2">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php require_once 'layout/web_footer.php' ?>