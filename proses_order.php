<?php
include 'koneksi.php';

$inputmentah = file_get_contents('php://input');
$dataKeranjang = json_decode($inputmentah, true);

if (!empty ($dataKeranjang)){
    $totalBayar = 0;
    foreach ($dataKeranjang as $item) {
        $totalBayar += ($item['harga'] * $item['jumlah']);
    }

    $queryOrder = "INSERT INTO tb_order (total_bayar) VALUES ('$totalBayar')";
    $suksesOrder = mysqli_query($koneksi, $queryOrder);

    if ($suksesOrder) {
        $idOrderBaru = mysqli_insert_id($koneksi);

        foreach ($dataKeranjang as $item) {
            $id_produk = $item['id_produk'];
            $jumlah_beli = $item['jumlah'];
            $subtotal = $item['harga'] * $item['jumlah'];

            $id_produk = mysqli_real_escape_string($koneksi, $id_produk);
            $jumlah_beli = mysqli_real_escape_string($koneksi , $jumlah_beli);

            $queryDetail = "INSERT INTO tb_detail_order (id_order, id_produk, jumlah, subtotal) 
                            VALUES ('$idOrderBaru', '$id_produk', '$jumlah_beli', '$subtotal')";
            mysqli_query($koneksi, $queryDetail);

            $queryPotongStok = "UPDATE tb_produk SET stok = stok - $jumlah_beli WHERE id_produk = '$id_produk'";
            mysqli_query($koneksi, $queryPotongStok);
        }
        
  echo json_encode([
            'status' => 'success', 
            'pesan' => 'Transaksi Berhasil! Nota #' . $idOrderBaru . ' telah dicatat dan stok dipotong.'
        ]);

    } else {
        echo json_encode(['status' => 'error', 'pesan' => 'Gagal membuat data order induk.']);
    }

} else {
    echo json_encode(['status' => 'error', 'pesan' => 'Keranjang belanja kosong!']);
}   
?>