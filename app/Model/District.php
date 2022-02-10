<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class District extends Model {

    /**
     * Generated
     */
    protected $table = 'districts';
    protected $fillable = ['id', 'name', 'region_id', 'created_at', 'updated_at'];
    
    public function region() {
        return $this->belongsTo(\App\Model\Region::class, 'region_id', 'id')->withDefault(['name' => 'Not Defined']);
    }

}
