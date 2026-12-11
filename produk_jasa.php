<?php

require_once('./jasa.php');
require_once('./virtualaccount.php');
require_once('./Qris.php');


use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\Qris;
use Pbo\Marketplace\virtualaccount;

//  objek
$produk = new Jasa();

$produk->setKode('P0001')->setNama('Laptop')->setHarga(10000000)->setStok(5);

//hasil
echo"produk: " .$produk->getNama();
echo"<br>";
echo"Harga: Rp." .$produk->getHarga();
echo"<br>";
echo"stok: " .$produk->getStok();
echo"<br>";
echo"Pajak: " .$produk->pajak()."%";
echo"<br>";
echo"<br>";
echo"Total Harga setelah pajak: Rp." .$produk->total();
echo"<br>";
echo "Metode Pembayaran: ". $produk->payment(new virtualaccount());
echo"<br>";
echo "Metode Pembayaran: ". $produk->payment(new Qris());
?>