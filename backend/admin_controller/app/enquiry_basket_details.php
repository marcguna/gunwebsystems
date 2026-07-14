<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class enquiry_basket_details extends Model
{
    protected $table = 'enquiry_basket_details';

    public function enquiryBasket()
    {
        return $this->hasMany('App\enquiry_basket', 'qn_number');
    }
}
