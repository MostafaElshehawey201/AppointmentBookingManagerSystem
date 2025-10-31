<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Admin extends Model
{
    use HasApiTokens;
    protected $fillable =[
        "name" , "email" , "phone" , "image" , "password" , "description"
    ];

    protected $hidden =[
        "password"
    ];

    public function Otps(){
        return $this->hasMany(Otp::class);
    }
}
