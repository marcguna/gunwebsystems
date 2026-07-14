<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Decoration extends Model
{
    protected $table='decoration';

    protected $fillable=['deco_print_type','deco_prod_code','deco_supp_code','deco_name','deco_logo_setup_charge','deco_main_type','deco_is_main_type','deco_weight_for_sorting','deco_priority','deco_is_shown_to_clients'];

    public function decoprice()
    {
        return $this->hasMany('App\Decoration_Price','decp_prod_code','deco_prod_code');
    }
}
