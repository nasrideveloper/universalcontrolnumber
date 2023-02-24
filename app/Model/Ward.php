<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Ward extends Model {

    /**
     * Generated
     */
    protected $table = 'admin.wards';
    protected $fillable = ['id', 'name', 'district_id', 'created_at', 'updated_at'];
    
    public function district() {
        return $this->belongsTo(\App\Model\District::class, 'district_id', 'id')->withDefault(['name' => 'Not Defined']);
    }

    public function schools() {
        return $this->hasMany(\App\Model\School::class,'ward_id', 'id');
    }
}
