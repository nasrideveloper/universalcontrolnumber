<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Parentrequest extends Model
{
    protected $table = 'admin.parent_requests';
    protected $fillable = [
        'parent_name',
        'email',
        'phone',
        'alternative_phone',
        'school_name',
        'school_phone',
        'school_email',
        'student_name',
        'student_class',
        'relation',
        'schema_name',
        'status',
        'comments',
        'created_at',
        'updated_at'
    ];
}
