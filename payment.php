<?php

namespace pbo\marketplace;

interface paymentinterface{

    public function pay();
}

class payment implements paymentinterface{

    public function pay(){
        return "metode pembayaran";
    }
}