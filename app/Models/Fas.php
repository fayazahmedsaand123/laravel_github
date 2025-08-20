<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fas extends Model
{
    protected $fillable = ['name','skill','nationally'];

    use HasFactory;
}
