<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class logo extends Model
{
    use HasFactory;
     protected $table='crmbranch';

    protected $fillable = ['id','branch','data_id'];

     public function user() 
{  
  return $this->belongsTo('App\user');
}  
}
