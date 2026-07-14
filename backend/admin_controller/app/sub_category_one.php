<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class sub_category_one extends Model
{
    protected $table='sub_category_one';

    public function toplevelcate()
    {
        return $this->belongsTo('App\top_level_category','suco_top_cat_id');
    }

    public function subcatetwo()
    {
        return $this->hasMany('App\sub_category_two');
    }

    public function product()
    {
        return $this->hasMany('App\product');
    }

    public function categoryProduct()
    {
        return $this->hasMany('App\category_product','catpro_sub_cat_one','id');
    }

}
