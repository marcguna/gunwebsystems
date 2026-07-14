<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class top_level_category extends Model
{
    protected $table='top_level_category';

    public function subcatone()
    {
        return $this->hasMany('App\sub_category_one','suco_top_cat_id','id');
    }

    public function subcattwo()
    {
        return $this->hasMany('App\sub_category_two');
    }

    public function product()
    {
        return $this->hasMany('App\product');
    }

}


