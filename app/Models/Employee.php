<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    /**
     * De velden die massaal ingevuld mogen worden (bijv. via create() of update()).
     */
    protected $fillable = [
        'firstname',
        'lastname',
    ];
}
