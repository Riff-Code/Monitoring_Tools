<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'is_active',
    ];

    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'ticket_category_id');
    }


    protected $casts = [
        'is_active' => 'boolean',
    ];
}
