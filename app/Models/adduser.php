<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class adduser extends Model
{
    use HasFactory;
     protected $table='data';
    protected $fillable=['id','addby','firstname','lastname','email','mobile','image', 'dob','address','gender','password'];

    // public function logo(): HasOne
    // {
    //     return $this->hasOne(logo::class);
    // }



    public function logo(){
        return $this->hasOne('App\logo', 'data_id');
    }
    
}
