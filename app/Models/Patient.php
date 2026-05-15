<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;


class Patient extends Model
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'document_photo_path',
    ];

}
