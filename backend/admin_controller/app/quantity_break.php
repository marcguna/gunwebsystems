<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class quantity_break extends Model
{
    protected $table = 'quantity_break';

    protected $fillable = ['quab_product_line_code', 'quab_quantity_break_level', 'quab_printed', 'quab_quantity', 'quab_price'];
}
