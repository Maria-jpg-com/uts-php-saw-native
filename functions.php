<?php

// Fungsi untuk mengamankan teks
function bersihkan($teks) {
    return htmlspecialchars(trim($teks), ENT_QUOTES, 'UTF-8');
}

// Fungsi untuk format rupiah
function rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Fungsi menentukan harga layanan
function hargaLayanan($layanan) {
    switch ($layanan) {
        case 'Print Hitam':
            return 500;

        case 'Print Warna':
            return 1500;

        case 'Fotokopi':
            return 300;

        case 'Jilid Spiral':
            return 5000;

        default:
            return 0;
    }
}

// Fungsi menghitung total pembayaran
function hitungTotalBayar($layanan, $jumlah, $member = false) {
    $subtotal = hargaLayanan($layanan) * $jumlah;

    if ($member) {
        $subtotal = $subtotal - ($subtotal * 0.10);
    }

    return $subtotal;
}