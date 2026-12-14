<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model {
    protected $fillable = [
        'full_name', 'email', 'phone', 'organization', 
        'service_interested_in', 'preferred_date', 'message', 'status'
    ];
    
    protected $casts = ['preferred_date' => 'date'];
}