<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Depertment extends Model
{
    protected $table = 'depertment';
    protected $primaryKey = 'id';

    public $timestamps = true; 

    protected $fillable = [
        'depertment'
    ];
}
