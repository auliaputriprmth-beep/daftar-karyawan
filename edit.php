<?php
session_start();
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM karyawan WHERE id_karyawan = '$id'");
$d = mysqli_fetch_array($data);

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

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM karyawan WHERE id_karyawan = '$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .form-header {
            text-align: center;
            margin-bottom: 30px;
            color: #4CAF50;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
        }
        .form-control:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 0 0.2rem rgba(76, 175, 80, 0.25);
        }
        .btn-primary {
            background-color: #4CAF50;
            border-color: #4CAF50;
        }
        .btn-primary:hover {
            background-color: #3d8b40;
            border-color: #3d8b40;
        }
        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #5a6268;
        }
        .form-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        .phone-input {
            position: relative;
        }
        .phone-input .input-group-text {
            background-color: #e9ecef;
        }
    </style>
</head>
<?php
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
<body>
    <div class="container">
        <div class="form-container">
            <div class="form-header">
                <h2><i class="bi bi-person-gear"></i> Edit Data Karyawan</h2>
                <p class="text-muted">Perbarui informasi karyawan di bawah ini</p>
            </div>
            
            <form action="proses.php" method="post">
                <input type="hidden" name="aksi" value="update">
                <input type="hidden" name="id_karyawan" value="<?php echo $d['id_karyawan']; ?>">
                
                <div class="form-group">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                        <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $d['nama']; ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="jabatan" class="form-label">Jabatan</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-briefcase-fill"></i></span>
                        <input type="text" class="form-control" id="jabatan" name="jabatan" value="<?php echo $d['jabatan']; ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="alamat" class="form-label">Alamat</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-geo-alt-fill"></i></span>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?php echo $d['alamat']; ?></textarea>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="gaji" class="form-label">Gaji</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="text" class="form-control" id="gaji" name="gaji" value="<?php echo $d['gaji']; ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="nomor_telepon" class="form-label">Nomor Telepon</label>
                    <div class="input-group phone-input">
                        <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                        <input type="tel" class="form-control" id="nomor_telepon" name="nomor_telepon" value="<?php echo $d['nomor_telepon']; ?>" required>
                    </div>
                    <div class="form-text">Format: +62812xxxx atau 0812xxxx</div>
                </div>
                
                <div class="form-group">
                    <label for="nama_perusahaan" class="form-label">Nama Perusahaan</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-building"></i></span>
                        <input type="text" class="form-control" id="nama_perusahaan" name="nama_perusahaan" value="<?php echo $d['nama_perusahaan']; ?>" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="direktur" class="form-label">Direktur</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                        <input type="text" class="form-control" id="direktur" name="direktur" value="<?php echo $d['direktur']; ?>" required>
                    </div>
                </div>
                
                <div class="form-actions">
                    <a href="index.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                    <div>
                        <button type="button" class="btn btn-info me-2" onclick="kirimNotifikasi()">
                            <i class="bi bi-whatsapp"></i> Kirim Notifikasi
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle"></i> Update Data
                        </button>
                    </div>
                </div>
            </form>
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
        
        function kirimNotifikasi() {
            if (confirm('Kirim notifikasi data ini ke admin WhatsApp?')) {
                window.location.href = 'proses_notifikasi.php?id=<?php echo $d['id_karyawan']; ?>';
            }
        }
    </script>
</body>
</html>