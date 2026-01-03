<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class crudcheck extends Model
{
    use HasFactory;
     protected $table='crmcrud';
    protected $fillable = ['id','name','email','mobile','address'];
}
