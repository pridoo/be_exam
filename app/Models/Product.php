<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $appends = ['formatted_date_time'];

    protected $casts = [
        'images' => 'array',
    ];

    protected $fillable = [
        'name', 'category', 'description', 'date_time', 'images',
    ];

    public function getFormattedDateTimeAttribute()
    {
        return \Carbon\Carbon::parse($this->date_time)->format('m-d-Y H:i:s');
    }
}
