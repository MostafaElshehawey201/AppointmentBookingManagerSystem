<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Otp extends Model
{
    protected $fillable =[
        "otp_code" , "expires_at" , "used" , "admin_id",
    ];

    protected $hidden =[
        "otp_code"
    ];

    // protected static function boot(){
    //     parent::boot();
    //     static::retrieved(function($otpDB){
    //         if(now()->greaterThan($otpDB->expires_at)){
    //             $otpDB->delete();
    //         }
    //     });
    // }

    public function Admin(){
        return $this->belongsTo(Admin::class);
    }
}
