<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class All_log extends Model
{
    protected $table = 'admin.all_log';

    public function all_settings(){
        return $this->belongsTo(All_setting::class,'schema_name','schema_name');
    }

}
