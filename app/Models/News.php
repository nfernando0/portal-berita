<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function getRouteKeyName()
    {
        return 'slug'; // Memberitahu Laravel untuk mencari berdasarkan kolom 'slug'
    }

    public function isBookmarked()
    {
        if (!auth()->check()) {
            return false;
        }
        return $this->bookmarks()->where('user_id', auth()->id())->exists();
    }

    public function bookmarks()
    {
        return $this->belongsToMany(User::class, 'bookmarks', 'news_id', 'user_id');
    }

    public function topics()
    {
        return $this->belongsToMany(Topic::class, 'news_topic', 'news_id', 'topic_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->latest(); // Urutkan dari yang terbaru
    }

    public function scopeFilter($query, array $filters)
    {
        // Cek jika ada request 'search'
        $query->when($filters['search'] ?? false, function ($query, $search) {
            return $query->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('body', 'like', '%' . $search . '%')
                    // Opsional: Cari juga berdasarkan nama penulis
                    ->orWhereHas('user', function ($query) use ($search) {
                        $query->where('username', 'like', '%' . $search . '%');
                    });
            });
        });
    }
}
