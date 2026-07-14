<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class sub_category_two extends Model
{
    protected $table='sub_category_two';

    public function topLevelCate()
    {
        return $this->belongsTo('App\top_level_category','suct_top_cat_id');
    }

    public function SubcateOne()
    {
        return $this->belongsTo('App\sub_category_one','suct_sub_cat_one_id');
    }

    public function product()
    {
        return $this->hasMany('App\product');
    }
}
