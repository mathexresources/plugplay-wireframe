<?php

namespace App\Models;

class StockReceipt extends Base
{
    public function product() { return $this->belongsTo(Product::class); }
    public function user() { return $this->belongsTo(User::class); }
}
