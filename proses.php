<?php
include 'koneksi.php';

session_start();

// Fungsi untuk mengirim notifikasi WhatsApp via Fonnte
function kirimNotifikasiWhatsApp($data, $target, $aksi = 'simpan') {
    $token = "YOUR_FONNTE_TOKEN"; // Ganti dengan token Fonnte Anda
    
    // Format pesan berdasarkan aksi
    if ($aksi == 'simpan') {
        $pesan = "Selamat anda telah dikirim dengan identitas:\n";
    } elseif ($aksi == 'update') {
        $pesan = "Data Anda telah diperbarui dengan identitas:\n";
    } elseif ($aksi == 'hapus') {
        $pesan = "Data Anda telah dihapus dari sistem dengan identitas:\n";
    }
    
    $pesan .= "Nama: " . $data['nama'] . "\n";
    $pesan .= "Jabatan: " . $data['jabatan'] . "\n";
    $pesan .= "Alamat: " . $data['alamat'] . "\n";
    $pesan .= "Gaji: Rp " . number_format($data['gaji'], 0, ',', '.') . "\n";
    $pesan .= "Nomor Telepon: " . $data['nomor_telepon'] . "\n";
    $pesan .= "Nama Perusahaan: " . $data['nama_perusahaan'] . "\n";
    $pesan .= "Direktur: " . $data['direktur'];
    
    if ($aksi == 'hapus') {
        $pesan .= "\n\nJika ini bukan Anda, segera hubungi admin.";
    }
    
    // Format nomor telepon untuk target
    $target = preg_replace('/[^0-9]/', '', $target);
    
    if (substr($target, 0, 1) === '0') {
        $target = '62' . substr($target, 1);
    } elseif (substr($target, 0, 2) !== '62') {
        $target = '62' . $target;
    }
    
    $curl = curl_init();
    
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://api.fonnte.com/send',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => array(
            'target' => $target,
            'message' => $pesan
        ),
        CURLOPT_HTTPHEADER => array(
            "Authorization: $token"
        ),
    ));
    
    $response = curl_exec($curl);
    $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
    $error = curl_error($curl);
    curl_close($curl);
    
    return [
        'success' => $httpcode == 200,
        'response' => $response,
        'error' => $error,
        'target' => $target
    ];
}

$aksi = $_POST['aksi'];

if ($aksi == 'simpan') {
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $alamat = $_POST['alamat'];
    $gaji = $_POST['gaji'];
    $nomor_telepon = $_POST['nomor_telepon'];
    $nama_perusahaan = $_POST['nama_perusahaan'];
    $direktur = $_POST['direktur'];
    
    // Hapus format currency dari gaji
    $gaji = str_replace('.', '', $gaji);
    
    $query = "INSERT INTO karyawan (nama, jabatan, alamat, gaji, nomor_telepon, nama_perusahaan, direktur) VALUES ('$nama', '$jabatan', '$alamat', '$gaji', '$nomor_telepon', '$nama_perusahaan', '$direktur')";
    
    if (mysqli_query($koneksi, $query)) {
        // Siapkan data untuk notifikasi
        $data_notifikasi = [
            'nama' => $nama,
            'jabatan' => $jabatan,
            'alamat' => $alamat,
            'gaji' => $gaji,
            'nomor_telepon' => $nomor_telepon,
            'nama_perusahaan' => $nama_perusahaan,
            'direktur' => $direktur
        ];
        
        // Kirim notifikasi WhatsApp ke nomor yang diisi
        $wa_result = kirimNotifikasiWhatsApp($data_notifikasi, $nomor_telepon, 'simpan');
        
        if ($wa_result['success']) {
            $_SESSION['notification'] = [
                'type' => 'success',
                'message' => 'Data karyawan berhasil ditambahkan dan notifikasi telah dikirim ke ' . $wa_result['target']
            ];
        } else {
            $_SESSION['notification'] = [
                'type' => 'warning',
                'message' => 'Data karyawan berhasil ditambahkan, tetapi notifikasi WhatsApp gagal dikirim. Error: ' . $wa_result['error']
            ];
        }
    } else {
        $_SESSION['notification'] = [
            'type' => 'danger',
            'message' => 'Gagal menambahkan data: ' . mysqli_error($koneksi)
        ];
    }
    
    header("location: index.php");
    
} elseif ($aksi == 'update') {
    $id = $_POST['id_karyawan'];
    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $alamat = $_POST['alamat'];
    $gaji = $_POST['gaji'];
    $nomor_telepon = $_POST['nomor_telepon'];
    $nama_perusahaan = $_POST['nama_perusahaan'];
    $direktur = $_POST['direktur'];
    
    // Hapus format currency dari gaji
    $gaji = str_replace('.', '', $gaji);
    
    // Ambil data lama untuk perbandingan
    $data_lama = mysqli_query($koneksi, "SELECT * FROM karyawan WHERE id_karyawan = '$id'");
    $d_lama = mysqli_fetch_array($data_lama);
    
    $query = "UPDATE karyawan SET nama='$nama', jabatan='$jabatan', alamat='$alamat', gaji='$gaji', nomor_telepon='$nomor_telepon', nama_perusahaan='$nama_perusahaan', direktur='$direktur' WHERE id_karyawan='$id'";
    
    if (mysqli_query($koneksi, $query)) {
        // Siapkan data untuk notifikasi
        $data_notifikasi = [
            'nama' => $nama,
            'jabatan' => $jabatan,
            'alamat' => $alamat,
            'gaji' => $gaji,
            'nomor_telepon' => $nomor_telepon,
            'nama_perusahaan' => $nama_perusahaan,
            'direktur' => $direktur
        ];
        
        // Kirim notifikasi WhatsApp ke nomor yang diisi
        $wa_result = kirimNotifikasiWhatsApp($data_notifikasi, $nomor_telepon, 'update');
        
        if ($wa_result['success']) {
            $_SESSION['notification'] = [
                'type' => 'success',
                'message' => 'Data karyawan berhasil diperbarui dan notifikasi telah dikirim ke ' . $wa_result['target']
            ];
        } else {
            $_SESSION['notification'] = [
                'type' => 'warning',
                'message' => 'Data karyawan berhasil diperbarui, tetapi notifikasi WhatsApp gagal dikirim. Error: ' . $wa_result['error']
            ];
        }
    } else {
        $_SESSION['notification'] = [
            'type' => 'danger',
            'message' => 'Gagal memperbarui data: ' . mysqli_error($koneksi)
        ];
    }
    
    header("location: index.php");
}
?>