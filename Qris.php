<?php

namespace pbo\marketplace;

require_once('./payment.php');

use pbo\marketplace\payment;

class Qris extends payment{
    public function pay(){
        return"Bayar Qris";
    }

}