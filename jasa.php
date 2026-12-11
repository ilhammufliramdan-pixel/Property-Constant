<?php

namespace Pbo\Marketplace;

require_once('./Property-Constant.php');
require_once('./payment.php');

use Pbo\Marketplace\produk;
use Pbo\Marketplace\payment;

class Jasa {
    
    use Produk;
    public function payment(payment $payment) {
        return $payment->pay();
    }

}
