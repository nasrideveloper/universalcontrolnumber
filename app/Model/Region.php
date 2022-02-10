<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Region extends Model {

    /**
     * Generated
     */
    protected $table = 'regions';
    protected $fillable = ['id', 'name', 'country_id','refer_zone_id', 'created_at', 'updated_at'];
    
}
