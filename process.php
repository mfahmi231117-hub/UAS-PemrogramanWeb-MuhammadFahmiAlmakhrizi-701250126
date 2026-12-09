<?php
session_start();
require_once 'classes/OrderTiket.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: index.php");
    exit;
}

$nama = trim($_POST['nama']);
$film = trim($_POST['film']);
$jam = $_POST['jam'];
$studio = $_POST['studio'];
$jumlah = (int) $_POST['jumlah'];
$bayar = (int) $_POST['bayar'];

if ($nama == "" || $film == "") {
    $_SESSION['hasil_terakhir'] = array(
        "status" => "Error",
        "pesan" => "Nama pembeli dan judul film tidak boleh kosong!"
    );
    header("Location: index.php");
    exit;
}

if ($jumlah < 1) {
    $_SESSION['hasil_terakhir'] = array(
        "status" => "Error",
        "pesan" => "Jumlah tiket minimal 1!"
    );
    header("Location: index.php");
    exit;
}

if ($bayar < 0) {
    $_SESSION['hasil_terakhir'] = array(
        "status" => "Error",
        "pesan" => "Uang bayar tidak boleh negatif!"
    );
    header("Location: index.php");
    exit;
}

$order = new OrderTiket($nama, $film, $jam, $studio, $jumlah, $bayar);

$daftar_kursi = array();
for ($i = 1; $i <= $order->getJumlah(); $i++) {
    $daftar_kursi[] = "A" . $i;
}
$kursi = implode(", ", $daftar_kursi);

$hasil = $order->prosesBayar();

if ($hasil['status'] == "Gagal") {
    $kursi = "-";
}

$transaksi = array(
    "nama" => $order->getNama(),
    "film" => $order->getFilm(),
    "jam" => $order->getJam(),
    "studio" => $order->getStudio(),
    "jumlah" => $order->getJumlah(),
    "kursi" => $kursi,
    "bayar" => $order->getBayar(),
    "diskon" => $order->getDiskon(),
    "total" => $hasil['total'],
    "kembalian" => $hasil['kembalian'],
    "status" => $hasil['status'],
    "pesan" => $hasil['pesan']
);

if (!isset($_SESSION['riwayat'])) {
    $_SESSION['riwayat'] = array();
}

$_SESSION['riwayat'][] = $transaksi;
$_SESSION['hasil_terakhir'] = $transaksi;

header("Location: index.php");
exit;