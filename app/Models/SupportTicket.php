<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    use HasFactory;

    protected $table = 'support_tickets';

    protected $fillable = [
        'ticket_number',
        'user_name',
        'user_email',
        'subject',
        'status'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public $timestamps = false;

    /*
    |--------------------------------
    | Relationships
    |--------------------------------
    */

    public function messages()
    {
        return $this->hasMany(TicketMessage::class, 'ticket_id');
    }
}
