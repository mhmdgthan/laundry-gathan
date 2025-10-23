<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blogs extends Model
{
    use HasFactory;

    protected $table = 'blogs';

    protected $fillable = [
        'title',
        'description',
        'image',
        'post_date',
        'author',
        'category_id',
    ];
    public function category()
    {
        return $this->belongsTo(BlogCategories::class, 'category_id');
    }
}
