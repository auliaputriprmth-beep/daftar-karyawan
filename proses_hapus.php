<?php
include 'koneksi.php';

session_start();

// Fungsi untuk mengirim notifikasi WhatsApp via Fonnte
function kirimNotifikasiWhatsApp($data, $target, $aksi = 'simpan') {
    $token = "KoJHpcgjniKBgR7q4zjc"; // Ganti dengan token Fonnte Anda
    
    // Format pesan untuk hapus data
    $pesan = "Data Anda telah dihapus dari sistem dengan identitas:\n";
    $pesan .= "Nama: " . $data['nama'] . "\n";
    $pesan .= "Jabatan: " . $data['jabatan'] . "\n";
    $pesan .= "Alamat: " . $data['alamat'] . "\n";
    $pesan .= "Gaji: Rp " . number_format($data['gaji'], 0, ',', '.') . "\n";
    $pesan .= "Nomor Telepon: " . $data['nomor_telepon'] . "\n";
    $pesan .= "Nama Perusahaan: " . $data['nama_perusahaan'] . "\n";
    $pesan .= "Direktur: " . $data['direktur'] . "\n\n";
    $pesan .= "Jika ini bukan Anda, segera hubungi admin.";
    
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

// Cek apakah parameter id ada
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Ambil data karyawan sebelum dihapus
    $query = "SELECT * FROM karyawan WHERE id_karyawan = '$id'";
    $result = mysqli_query($koneksi, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $d = mysqli_fetch_array($result);
        
        // Hapus data
        $delete_query = "DELETE FROM karyawan WHERE id_karyawan = '$id'";
        
        if (mysqli_query($koneksi, $delete_query)) {
            // Siapkan data untuk notifikasi
            $data_notifikasi = [
                'nama' => $d['nama'],
                'jabatan' => $d['jabatan'],
                'alamat' => $d['alamat'],
                'gaji' => $d['gaji'],
                'nomor_telepon' => $d['nomor_telepon'],
                'nama_perusahaan' => $d['nama_perusahaan'],
                'direktur' => $d['direktur']
            ];
            
            // Kirim notifikasi WhatsApp ke nomor yang diisi
            $wa_result = kirimNotifikasiWhatsApp($data_notifikasi, $d['nomor_telepon'], 'hapus');
            
            if ($wa_result['success']) {
                $_SESSION['notification'] = [
                    'type' => 'success',
                    'message' => 'Data karyawan berhasil dihapus dan notifikasi telah dikirim ke ' . $wa_result['target']
                ];
            } else {
                $_SESSION['notification'] = [
                    'type' => 'warning',
                    'message' => 'Data karyawan berhasil dihapus, tetapi notifikasi WhatsApp gagal dikirim. Error: ' . $wa_result['error']
                ];
            }
        } else {
            $_SESSION['notification'] = [
                'type' => 'danger',
                'message' => 'Gagal menghapus data: ' . mysqli_error($koneksi)
            ];
        }
    } else {
        $_SESSION['notification'] = [
            'type' => 'danger',
            'message' => 'Data karyawan tidak ditemukan'
        ];
    }
} else {
    $_SESSION['notification'] = [
        'type' => 'danger',
        'message' => 'Parameter ID tidak ditemukan'
    ];
}

header("location: index.php");
exit;
?>