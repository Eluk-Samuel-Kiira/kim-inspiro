<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Service extends Model {
    protected $fillable = ['title', 'description', 'features', 'theme', 'order', 'is_active'];
    
    protected $casts = [
        'features' => 'array',
        'is_active' => 'boolean',
    ];
}