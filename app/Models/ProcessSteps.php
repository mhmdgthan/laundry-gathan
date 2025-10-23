<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcessSteps extends Model
{
    use HasFactory;

    protected $table = 'process_steps';

    protected $fillable = [
        'title',
        'description',
        'icon_image',
        'order_number',
    ];
}
