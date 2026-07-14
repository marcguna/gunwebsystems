<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Decoration_Price extends Model
{
    protected $table='decoration_price';

    protected $fillable=['decp_print_type','decp_prod_code','decp_supp_code','decp_qty_break_leve','decp_quantity','decp_price'];

    public function decoration()
    {
        return $this->belongsTo('App\Decoration','deco_prod_code');
    }
}
