<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class category_product extends Model
{
    protected $table ='category_and_products';

    public function topcate()
    {
        return $this->belongsTo('App\top_level_category','catpro_main_cat_id');
    }

    public function subcateone()
    {
        return $this->belongsTo('App\sub_category_one','catpro_sub_cat_one');
    }

    public function subcatetwo()
    {
        return $this->belongsTo('App\sub_category_two','catpro_sub_cat_two');
    }

    public function products()
    {
        return $this->hasMany('App\product','prod_product_code','catpro_prod_code');
    }

}
