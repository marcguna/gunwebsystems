<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    protected $table = 'product';

    protected $fillable = ['prod_product_code', 'prod_supplier_code', 'product_name', 'prod_short_description',
        'prod_long_description', 'prod_top_category', 'prod_sub_category_one',
        'prod_sub_category_two', 'prod_printed', 'prod_printed_type', 'prod_decoration_type',
        'prod_image1', 'prod_image2', 'prod_image3', 'prod_number_of_items_per_unit_price',
        'prod_number_of_units_per_carton', 'prod_width', 'prod_length', 'prod_depth',
        'prod_carton_weight', 'prod_is_registration_required', 'prod_flag', 'prod_sorting', 'prod_new_arrival'];


}
