<?php
include 'koneksi.php';

session_start();

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM karyawan WHERE id_karyawan = '$id'");
$d = mysqli_fetch_array($data);

// Fungsi untuk mengirim notifikasi WhatsApp via Fonnte
function kirimNotifikasiWhatsApp($data, $target, $aksi = 'simpan') {
    $token = "KoJHpcgjniKBgR7q4zjc"; // Ganti dengan token Fonnte Anda
    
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
$wa_result = kirimNotifikasiWhatsApp($data_notifikasi, $d['nomor_telepon'], 'update');

if ($wa_result['success']) {
    $_SESSION['notification'] = [
        'type' => 'success',
        'message' => 'Notifikasi WhatsApp berhasil dikirim ke ' . $wa_result['target']
    ];
} else {
    $_SESSION['notification'] = [
        'type' => 'warning',
        'message' => 'Notifikasi WhatsApp gagal dikirim. Error: ' . $wa_result['error']
    ];
}

// Redirect kembali ke halaman edit dengan parameter notifikasi
header("location: edit.php?id=$id");
?>