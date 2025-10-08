<?php
function dateID($tanggal)
{
    // Cek jika kosong atau format tidak valid
    if (empty($tanggal) || $tanggal == '0000-00-00') {
        return '-';
    }

    // Daftar nama bulan dalam Bahasa Indonesia
    $bulan = [
        1 => 'Januari', 
        'Februari', 
        'Maret', 
        'April', 
        'Mei', 
        'Juni', 
        'Juli', 
        'Agustus', 
        'September', 
        'Oktober', 
        'November', 
        'Desember'
    ];

    // Pecah tanggal berdasarkan tanda "-"
    $pecahkan = explode('-', $tanggal);

    // Pastikan formatnya benar (yyyy-mm-dd)
    if (count($pecahkan) !== 3) {
        return '-';
    }

    // Kembalikan dalam format: 7 Oktober 2025
    return (int)$pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
}
?>
