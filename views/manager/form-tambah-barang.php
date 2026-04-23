<?php include '../../layouts/session.php'; ?>
<?php
$base_path = '../../';
require_once '../../controllers/barangcontrollers.php';
require_once '../../controllers/barangmasukcontrollers.php';
require_once '../../controllers/barangKeluarControllers.php';

// Fetch barang list for dropdowns
$barang_list = getAllBarang();

// Handle notifications from query params
$notification = '';
$notification_type = '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'barang_not_found':
            $notification = 'Barang yang dimasukkan belum terdaftar. Silakan tambah barang terlebih dahulu.';
            $notification_type = 'danger';
            break;
        case 'insufficient_stock':
            $notification = 'Stok barang tidak mencukupi untuk barang keluar.';
            $notification_type = 'danger';
            break;
        default:
            $notification = 'Terjadi kesalahan.';
            $notification_type = 'danger';
    }
} elseif (isset($_GET['success'])) {
    switch ($_GET['success']) {
        case 'created':
            $notification = 'Data berhasil ditambahkan.';
            $notification_type = 'success';
            break;
        case 'updated':
            $notification = 'Data berhasil diperbarui.';
            $notification_type = 'success';
            break;
        case 'deleted':
            $notification = 'Data berhasil dihapus.';
            $notification_type = 'success';
            break;
    }
}
?>

<?php include '../../layouts/main.php'; ?>

<head>
    <title>Form Manajemen Barang | Inventory System</title>
    <?php include '../../layouts/title-meta.php'; ?>
    <?php include '../../layouts/head-css.php'; ?>
</head>

<body>
    <div class="wrapper">
        <?php include 'menu.php'; ?>
        <div class="content-page">
            <div class="content">
                <div class="container-fluid">

                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Inventory</a></li>
                                        <li class="breadcrumb-item active">Form Manajemen Barang</li>
                                    </ol>
                                </div>
                                <h4 class="page-title">Form Manajemen Barang</h4>
                            </div>
                        </div>
                    </div>

                    <?php if ($notification): ?>
                        <div class="alert alert-<?php echo $notification_type; ?> alert-dismissible fade show" role="alert">
                            <?php echo $notification; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    <!-- Eksperimen start -->
                    <div class="col-xl-12">
                        <div class="card">
                            <div class="card-body">
                                <ul class="nav nav-tabs nav-justified nav-bordered mb-3">
                                    <li class="nav-item">
                                        <a href="#barang-masuk" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                                            Barang Masuk
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#Tambah-barang" data-bs-toggle="tab" aria-expanded="true" class="nav-link active">
                                            Tambah barang
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="#Barang-keluar" data-bs-toggle="tab" aria-expanded="false" class="nav-link">
                                            Barang keluar
                                        </a>
                                    </li>
                                </ul>

                                <div class="tab-content">
                                    <div class="tab-pane" id="barang-masuk">
                                        <div class="col-lg-12">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h4 class="header-title">Barang Masuk</h4>
                                                    <p class="text-muted fs-14">Form untuk mencatat barang masuk ke inventory</p>

                                                    <form method="POST" action="../../controllers/barangmasukcontrollers.php">
                                                        <input type="hidden" name="action" value="create">
                                                        <input type="hidden" name="created_by" value="<?php echo $_SESSION['user_id']; ?>">

                                                        <div class="mb-3">
                                                            <label for="id_barang_masuk" class="form-label">Pilih Barang</label>
                                                            <select class="form-select" id="id_barang_masuk" name="id_barang" required data-toggle="select2">
                                                                <option value="">-- Pilih Barang --</option>
                                                                <?php foreach ($barang_list as $barang): ?>
                                                                    <option value="<?php echo $barang['id']; ?>"><?php echo htmlspecialchars($barang['nama_barang']); ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="jumlah_masuk" class="form-label">Jumlah</label>
                                                            <input type="number" class="form-control" id="jumlah_masuk" name="jumlah" min="1" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                                                            <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="tanggal_kadaluarsa" class="form-label">Tanggal Kadaluarsa (Optional)</label>
                                                            <input type="date" class="form-control" id="tanggal_kadaluarsa" name="tanggal_kadaluarsa">
                                                        </div>
                                                        <!-- Removed Status Rusak field as it does not exist in database -->
                                                        <div class="mb-3">
                                                            <label for="supplier" class="form-label">Supplier</label>
                                                            <input type="text" class="form-control" id="supplier" name="supplier" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="keterangan" class="form-label">Keterangan</label>
                                                            <textarea class="form-control" id="keterangan" name="keterangan" rows="2"></textarea>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary">Tambah Barang Masuk</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane show active" id="Tambah-barang">
                                        <div class="col-lg-12">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h4 class="header-title">Tambah Barang</h4>
                                                    <p class="text-muted fs-14">Form untuk menambah barang baru ke sistem inventory</p>

                                                    <form method="POST" action="../../controllers/barangcontrollers.php" enctype="multipart/form-data">
                                                        <input type="hidden" name="action" value="create">
                                                        <input type="hidden" name="created_by" value="<?php echo $_SESSION['user_id']; ?>">

                                                        <div class="mb-3">
                                                            <label for="gambar" class="form-label">Gambar Barang</label>
                                                            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="nama_barang" class="form-label">Nama Barang</label>
                                                            <input type="text" class="form-control" id="nama_barang" name="nama_barang" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="deskripsi" class="form-label">Deskripsi</label>
                                                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required></textarea>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="kategori" class="form-label">Kategori</label>
                                                            <input type="text" class="form-control" id="kategori" name="kategori" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="harga_satuan" class="form-label">Harga Satuan</label>
                                                            <input type="number" class="form-control" id="harga_satuan" name="harga_satuan" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="lokasi" class="form-label">Lokasi</label>
                                                            <input type="text" class="form-control" id="lokasi" name="lokasi" required>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary">Tambah Barang</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="Barang-keluar">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h4 class="header-title">Barang Keluar</h4>
                                                        <p class="text-muted fs-14">Form untuk mencatat barang keluar dari inventory</p>

                                                        <form method="POST" action="../../controllers/barangKeluarControllers.php">
                                                            <input type="hidden" name="action" value="create">
                                                            <input type="hidden" name="created_by" value="<?php echo $_SESSION['user_id']; ?>">

                                                            <div class="mb-3">
                                                                <label for="id_barang_keluar" class="form-label">Pilih Barang</label>
                                                                <select class="form-select" id="id_barang_keluar" name="id_barang" required data-toggle="select2">
                                                                    <option value="">Pilih Barang</option>
                                                                    <?php foreach ($barang_list as $barang): ?>
                                                                        <option value="<?php echo $barang['id']; ?>" data-stok="<?php echo $barang['jumlah_stok']; ?>">
                                                                            <?php echo htmlspecialchars($barang['nama_barang']); ?> (Stok: <?php echo $barang['jumlah_stok']; ?>)
                                                                        </option>
                                                                    <?php endforeach; ?>
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="jumlah_keluar" class="form-label">Jumlah</label>
                                                                <input type="number" class="form-control" id="jumlah_keluar" name="jumlah" min="1" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="tanggal_keluar" class="form-label">Tanggal Keluar (Optional)</label>
                                                                <input type="date" class="form-control" id="tanggal_keluar" name="tanggal_keluar">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="deskripsi_keluar" class="form-label">Deskripsi</label>
                                                                <textarea class="form-control" id="deskripsi_keluar" name="deskripsi" rows="2"></textarea>
                                                            </div>
                                                            <button type="submit" class="btn btn-primary">Tambah Barang Keluar</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- end card-body -->
                        </div> <!-- end card-->
                    </div> <!-- end col -->

                </div> <!-- container -->
            </div> <!-- content -->

            <?php include '../../layouts/footer.php'; ?>
        </div>
    </div>

    <?php include '../../layouts/right-sidebar.php'; ?>
    <?php include '../../layouts/footer-scripts.php'; ?>

    <!-- App js -->
    <script src="<?php echo $base_path; ?>assets/js/app.min.js"></script>

    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').alert('close');
        }, 5000);

        $(document).ready(function() {
            // Initialize Select2 with configuration
            function initSelect2(element, parent) {
                $(element).select2({
                    // theme: 'bootstrap-5',
                    dropdownParent: parent || $('body'),
                    width: '100%',
                    placeholder: 'Cari dan pilih barang...',
                    allowClear: true,
                    dropdownCssClass: 'select2-dropdown'
                });
            }

            // Initialize Select2 for all dropdowns
            $('[data-toggle="select2"]').each(function() {
                initSelect2(this);
            });

            // Re-initialize Select2 when tabs are shown
            $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                var target = $(e.target).attr("href"); // activated tab
                $(target).find('select[data-toggle="select2"]').each(function() {
                    initSelect2(this);
                });
            });
        });
    </script>
</body>

</html>