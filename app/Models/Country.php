<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
public function city(){
    return $this->hasMany(City::class);
}
 public function events(){
    return $this->hasMany(Event::class);
 }
}
