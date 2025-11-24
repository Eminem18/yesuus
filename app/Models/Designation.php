<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    protected $table = 'designation';
    protected $primaryKey = 'id';

    public $timestamps = true; 

    protected $fillable = [
        'designation'
    ];
}
