<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class quick_quote_request extends Model
{
    protected $table = 'quick_quote_request';

    protected $fillable = [
        'qqr_client',
        'qqr_client_email',
        'qqr_pro_code',
        'qqr_pro_seo',
        'qqr_pro_name',
        'qqr_qty',
        'qqr_print_color',
        'qqr_company',
        'qqr_state',
        'qqr_contact',
    ];
}
