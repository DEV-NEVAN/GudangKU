<?php
// Sertakan file FPDF
require('fpdf/fpdf.php');

// Sertakan koneksi ke database
include_once("koneksi.php");

// Periksa apakah ID produk dikirim melalui URL
if (isset($_GET['id'])) {
    $id_barang = $_GET['id'];

    // Query untuk mendapatkan data barang berdasarkan ID
    $query = "SELECT * FROM tb_produk WHERE no_produk = '$id_barang'";
    $hasil = mysqli_query($koneksi, $query);

    if ($data = mysqli_fetch_assoc($hasil)) {
        // Buat objek FPDF
        $pdf = new FPDF();
        $pdf->AddPage();

        // Atur font
        $pdf->SetFont('Arial', 'B', 16);

        // Judul Laporan
        $pdf->Cell(190, 10, 'Laporan Data Barang', 0, 1, 'C');

        // Pindah ke baris berikutnya
        $pdf->Ln(10);

        // Set font untuk isi laporan
        $pdf->SetFont('Arial', '', 12);

        // Cetak data barang
        $pdf->Cell(50, 10, 'No Produk', 1);
        $pdf->Cell(140, 10, $data['no_produk'], 1, 1);

        $pdf->Cell(50, 10, 'Nama Produk', 1);
        $pdf->Cell(140, 10, $data['nama_produk'], 1, 1);

        $pdf->Cell(50, 10, 'Merk Produk', 1);
        $pdf->Cell(140, 10, $data['merk'], 1, 1);

        $pdf->Cell(50, 10, 'Harga Produk', 1);
        $pdf->Cell(140, 10, $data['harga'], 1, 1);

        $pdf->Cell(50, 10, 'Stok Produk', 1);
        $pdf->Cell(140, 10, $data['stok'], 1, 1);

        // Output PDF ke browser
        $pdf->Output();
    } else {
        echo "Data barang tidak ditemukan.";
    }
} else {
    echo "Parameter ID tidak ditemukan.";
}
?>
