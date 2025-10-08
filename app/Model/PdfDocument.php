<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PdfDocument extends Model
{
    use HasFactory;

    protected $table = 'pdfdocument';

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