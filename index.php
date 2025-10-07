<?php
session_start();
include 'koneksi.php';

// Tampilkan notifikasi jika ada
if (isset($_SESSION['notification'])) {
    $notification = $_SESSION['notification'];
    $alertClass = $notification['type'] === 'success' ? 'alert-success' : 'alert-danger';
    $icon = $notification['type'] === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
    
    echo '<div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
        <div class="toast show align-items-center text-white bg-' . $notification['type'] . ' border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi ' . $icon . ' me-2"></i>' . $notification['message'] . '
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>';
    
    // Hapus notifikasi dari session
    unset($_SESSION['notification']);
}
?>
<?php
include 'koneksi.php';

// Tampilkan notifikasi jika ada
if (isset($_SESSION['notification'])) {
    $notification = $_SESSION['notification'];
    $alertClass = $notification['type'] === 'success' ? 'alert-success' : 'alert-danger';
    $icon = $notification['type'] === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
    
    echo '<div class="position-fixed top-0 end-0 p-3" style="z-index: 11">
        <div class="toast show align-items-center text-white bg-' . $notification['type'] . ' border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="bi ' . $icon . ' me-2"></i>' . $notification['message'] . '
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>';
    
    // Hapus notifikasi dari session
    unset($_SESSION['notification']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background-color: #4CAF50 !important;
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }
        .container {
            margin-top: 30px;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .card-header {
            background-color: #4CAF50;
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 15px 20px;
        }
        .btn-primary {
            background-color: #4CAF50;
            border-color: #4CAF50;
        }
        .btn-primary:hover {
            background-color: #3d8b40;
            border-color: #3d8b40;
        }
        .table {
            margin-bottom: 0;
        }
        .table th {
            border-top: none;
            background-color: #f8f9fa;
            font-weight: 500;
        }
        .table td {
            vertical-align: middle;
        }
        .action-buttons .btn {
            margin-right: 5px;
        }
        .form-label {
            font-weight: 500;
        }
        .form-control:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25);
        }
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }
        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            color: #dee2e6;
        }
        .phone-badge {
            background-color: #e9ecef;
            color: #495057;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.85rem;
        }
        .gaji-text {
            font-weight: 500;
            color: #4CAF50;
        }
        .company-badge {
            background-color: #e3f2fd;
            color: #0d47a1;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.85rem;
        }
        .director-badge {
            background-color: #f3e5f5;
            color: #4a148c;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-building"></i> Sistem Manajemen Karyawan
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-person-plus-fill"></i> Tambah Karyawan Baru</h5>
                    </div>
                    <div class="card-body">
                        <form action="proses.php" method="post">
                            <input type="hidden" name="aksi" value="simpan">
                            
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                    <input type="text" class="form-control" id="nama" name="nama" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="jabatan" class="form-label">Jabatan</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-briefcase-fill"></i></span>
                                    <input type="text" class="form-control" id="jabatan" name="jabatan" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-geo-alt-fill"></i></span>
                                    <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="gaji" class="form-label">Gaji</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="text" class="form-control" id="gaji" name="gaji" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="nomor_telepon" class="form-label">Nomor Telepon</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                                    <input type="tel" class="form-control" id="nomor_telepon" name="nomor_telepon" required>
                                </div>
                                <div class="form-text">Format: +62812xxxx atau 0812xxxx</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="nama_perusahaan" class="form-label">Nama Perusahaan</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-building"></i></span>
                                    <input type="text" class="form-control" id="nama_perusahaan" name="nama_perusahaan" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="direktur" class="form-label">Direktur</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                                    <input type="text" class="form-control" id="direktur" name="direktur" required>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-save"></i> Simpan Data
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-7">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-people-fill"></i> Daftar Karyawan</h5>
                        <span class="badge bg-light text-dark">
                            <?php 
                            $count = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM karyawan"));
                            echo $count . " Karyawan";
                            ?>
                        </span>
                    </div>
                    <div class="card-body p-0">
                        <?php
                        $data = mysqli_query($koneksi, "SELECT * FROM karyawan");
                        if (mysqli_num_rows($data) > 0) {
                        ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Perusahaan</th>
                                        <th>Telepon</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while ($d = mysqli_fetch_array($data)) {
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px;">
                                                    <i class="bi bi-person-fill text-secondary"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold"><?php echo $d['nama']; ?></div>
                                                    <div class="small text-muted"><?php echo $d['jabatan']; ?></div>
                                                    <div class="small text-muted"><?php echo $d['alamat']; ?></div>
                                                    <div class="small text-muted">Gaji: Rp <?php echo number_format($d['gaji'], 0, ',', '.'); ?></div>
                                                    <div class="small text-muted">Direktur: <?php echo $d['direktur']; ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="company-badge">
                                                <i class="bi bi-building"></i> <?php echo $d['nama_perusahaan']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="phone-badge">
                                                <i class="bi bi-telephone"></i> <?php echo $d['nomor_telepon']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="edit.php?id=<?php echo $d['id_karyawan']; ?>" class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="proses_hapus.php?id=<?php echo $d['id_karyawan']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data karyawan ini?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                        <?php } else { ?>
                        <div class="empty-state">
                            <i class="bi bi-people"></i>
                            <h5>Belum ada data karyawan</h5>
                            <p>Silakan tambahkan data karyawan baru</p>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validasi format nomor telepon
        document.getElementById('nomor_telepon').addEventListener('input', function() {
            const phoneRegex = /^(\+62|0)[0-9]{9,13}$/;
            const phoneInput = this;
            
            if (!phoneRegex.test(phoneInput.value) && phoneInput.value !== '') {
                phoneInput.classList.add('is-invalid');
            } else {
                phoneInput.classList.remove('is-invalid');
            }
        });
        
        // Format mata uang otomatis
        document.getElementById('gaji').addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            let formattedValue = new Intl.NumberFormat('id-ID').format(value);
            this.value = formattedValue;
        });
    </script>
</body>
</html>