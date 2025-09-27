<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Table name (optional if default 'events')
     */
    protected $table = 'events';

    /**
     * Fillable fields for mass assignment
     */
    protected $fillable = [
        'user_id',          // User who created the event
        'name',             // Event name
        'address',          // Event address
        'contact',          // Contact number
        'event_type',       // Type of event
        'event_date',
        'end_date',        // Date of the event
        'event_time',       // Time of the event
        'event_location',   // Location
        'payment',          // Payment amount (optional)
        'status',           // Event status (pending/approved)
    ];

    /**
     * Casts for automatic type conversion
     */
    protected $casts = [
        'event_date' => 'date',
        'end_date'   => 'date',   // <-- Add this line
        'payment'    => 'decimal:2',
    ];

    /**
     * Relationship: Event belongs to a User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
