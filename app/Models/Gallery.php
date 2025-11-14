<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Gallery extends Model
{
    protected $fillable = [
        'category','title','short_desc','image','details'
    ];

    protected $casts = [
        'details' => 'array',
    ];

    // helper untuk mendapatkan image url
    public function imageUrl()
    {
        return $this->image ? asset('storage/' . $this->image) : asset('images/default-thumb.png');
    }
}
