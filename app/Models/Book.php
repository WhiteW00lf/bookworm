<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    //
    public $fillable = ['name', 'total_pages', 'pages_read', 'is_active', 'author', 'started_when'];

    public function user() {
        return $this->belongsTo('App\Models\User');
    }
}


