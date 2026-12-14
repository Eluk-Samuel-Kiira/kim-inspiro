<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model {
    protected $fillable = ['client_name', 'client_title', 'quote', 'is_approved', 'order'];
    
    protected $casts = ['is_approved' => 'boolean'];
}