<?php

namespace Pbo\Marketplace;

require_once('./Property-Constant.php');

use Pbo\Marketplace\produk;

class Jasa {
    
    use Produk;
    public const PAJAK = 0.11;
    public function payment($tipe) {

        return match($tipe) {
            "virtual" => "Virtual Account",
            "qris" => "QRIS",
            default => "pembayaran hanya bisa va dan qris"
        };
    }

}
