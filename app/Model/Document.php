<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $table = 'documents';

    protected $fillable = [
        'file_path',
        'document',
        'filename',
        'mime_type'
    ];

    protected $casts = [
        'document' => 'binary',
    ];
}