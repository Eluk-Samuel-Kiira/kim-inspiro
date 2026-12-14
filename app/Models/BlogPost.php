<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BlogPost extends Model {
    protected $fillable = [
        'user_id', 'title', 'slug', 'excerpt', 'content', 
        'featured_image', 'is_published', 'published_at', 'views' // <-- Added here
    ];
    
    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'views' => 'integer',
    ];

    protected static function boot() {
        parent::boot();
        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
        });
    }

    public function author() {
        return $this->belongsTo(User::class, 'user_id');
    }
}