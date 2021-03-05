<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class All_setting extends Model
{
    protected $table = 'admin.all_setting';


    public function all_logs(){
        return $this->hasMany(All_log::class,'schema_name','schema_name');
    }

}
