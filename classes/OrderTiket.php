<?php

class OrderTiket
{
    private $nama;
    private $film;
    private $jam;
    private $studio;
    private $jumlah;
    private $bayar;

    public function __construct($nama, $film, $jam, $studio, $jumlah, $bayar)
    {
        $this->nama = $nama;
        $this->film = $film;
        $this->jam = $jam;
        $this->studio = $studio;
        $this->jumlah = $jumlah;
        $this->bayar = $bayar;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function setNama($nama)
    {
        $this->nama = $nama;
    }

    public function getFilm()
    {
        return $this->film;
    }

    public function setFilm($film)
    {
        $this->film = $film;
    }

    public function getJam()
    {
        return $this->jam;
    }

    public function setJam($jam)
    {
        $this->jam = $jam;
    }

    public function getStudio()
    {
        return $this->studio;
    }

    public function setStudio($studio)
    {
        $this->studio = $studio;
    }

    public function getJumlah()
    {
        return $this->jumlah;
    }

    public function setJumlah($jumlah)
    {
        $this->jumlah = $jumlah;
    }

    public function getBayar()
    {
        return $this->bayar;
    }

    public function setBayar($bayar)
    {
        $this->bayar = $bayar;
    }

    public function getHargaDasar()
    {
        switch ($this->studio) {
            case "Regular":
                $harga = 40000;
                break;
            case "VIP":
                $harga = 65000;
                break;
            case "IMAX":
                $harga = 85000;
                break;
            default:
                $harga = 0;
                break;
        }

        return $harga;
    }

    public function getDiskon()
    {
        $subtotal = $this->getHargaDasar() * $this->jumlah;
        $diskon = 0;

        if ($this->jumlah >= 4) {
            $diskon = $subtotal * 0.1;
        }

        return $diskon;
    }

    public function hitungTotal()
    {
        $subtotal = $this->getHargaDasar() * $this->jumlah;
        $total = $subtotal - $this->getDiskon();

        return $total;
    }

    public function prosesBayar()
    {
        $total = $this->hitungTotal();

        if ($this->bayar < $total) {
            $kurang = $total - $this->bayar;
            $status = "Gagal";
            $pesan = "Uang bayar kurang Rp " . number_format($kurang, 0, ',', '.') . ". Pesanan gagal diproses.";
            $kembalian = 0;
        } elseif ($this->bayar > $total) {
            $kembalian = $this->bayar - $total;
            $status = "Berhasil";
            $pesan = "Pembayaran berhasil. Kembalian Rp " . number_format($kembalian, 0, ',', '.') . ".";
        } else {
            $kembalian = 0;
            $status = "Berhasil";
            $pesan = "Pembayaran berhasil dengan uang pas.";
        }

        return array(
            "status" => $status,
            "pesan" => $pesan,
            "total" => $total,
            "kembalian" => $kembalian
        );
    }
}