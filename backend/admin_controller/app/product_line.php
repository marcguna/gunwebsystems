<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class product_line extends Model
{
    protected $table = 'product_line';

    protected $fillable = ['prol_product_code', 'prol_product_line_code', 'prol_printed', 'prol_color', 'prol_image1', 'prol_image2', 'prol_image3'];
}
