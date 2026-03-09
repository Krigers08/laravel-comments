<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PostStatus extends Model
{
    use HasFactory;

    protected $table = 'post_statuses';
    protected $fillable = ['name', 'description'];

    public function posts()
    {
        return $this->hasMany(Post::class, 'status_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($status) {
            if ($status->posts()->exists()) {
                throw new \Exception("No");
            }
        });
    }
}
