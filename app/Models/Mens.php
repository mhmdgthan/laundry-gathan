<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mens extends Model
{
    use HasFactory;

    protected $table = 'mens';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'photo_url',
        'status',
    ];
    public function services()
    {
        return $this->hasMany(Service::class, 'author_id');
    }
}
