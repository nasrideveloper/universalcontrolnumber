<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UniversalControlNumber extends Model
{
    use HasFactory;

    protected $table = 'universal_control_numbers';

    protected $fillable = [
        'organization_name',
        'day',
        'month',
        'year',
        'full_name',
        'designation',
        'telephone',
        'email',
        'signature',
        'date',
        'stamp',
        'id_documents',
        'attestation_name',
        'attestation_organization',
        'attestation_signature',
        'attestation_qualification',
        'attestation_date',
        'status'
    ];

    protected $casts = [
        'date' => 'date',
        'attestation_date' => 'date',
        'id_documents' => 'array'
    ];

    /**
     * Get the formatted agreement date
     */
    public function getAgreementDateAttribute()
    {
        return "{$this->day}/{$this->month}/{$this->year}";
    }

    /**
     * Scope a query to only include pending applications.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include approved applications.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope a query to only include rejected applications.
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
}