<?php

namespace Pbo\Marketplace;

require_once('./PropertyConstan.php');

use Pbo\Marketplace\Produk;

class Jasa {

    use Produk;

    public function payment(Payment $payment) {
        
        return $payment->pay(); {
            
        };
    }
}