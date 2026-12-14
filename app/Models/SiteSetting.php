<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model {
    protected $fillable = ['key', 'value', 'type'];
    
    // Helper to easily fetch settings
    public static function get($key, $default = null) {
        return static::where('key', $key)->value('value') ?? $default;
    }
}