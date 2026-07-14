<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class enquiry_basket extends Model
{
    protected $table = 'enquiry_basket';

    public function enquiryBasDetail()
    {
        return $this->belongsTo('App\enquiry_basket_details','qn_number');
    }
}
