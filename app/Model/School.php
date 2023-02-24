<?php namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class School extends Model {

    /**
     * Generated
     */
    protected $table = 'admin.schools';
    protected $fillable = ['id','name','ownership','type','students','ward_id','zone','nmb_school_name','nmb_zone',
    'branch_code','branch_name','account_number','schema_name','nmb_branch','country_id','status','registered'];

    public function users() {
        return $this->hasManyThrough(\App\Model\UsersSchool::class,\App\Models\User::class);
    }
    
    public function ward() {
        return $this->belongsTo(\App\Model\Ward::class, 'ward_id', 'id')->withDefault(['name' => 'Not Defined']);
    }

    public function contacts() {
        return $this->hasMany(\App\Model\SchoolContact::class);
    }
}
