<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
class Post extends Model
{
    use HasFactory;

    protected $fillable = ['title','description','image_path'];
    protected $appends  = ['image_url'];

    public function user() { return $this->belongsTo(User::class); }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () =>
            $this->image_path ? asset('storage/'.$this->image_path) : null
        );
    }
}