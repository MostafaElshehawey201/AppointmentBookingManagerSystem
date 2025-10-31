<?php

namespace App\Repositories\Admin;

use App\Interfaces\Admin\AdminOtpInterface;
use App\Models\Otp;

class AdminOtpRepository implements AdminOtpInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function methodAdminOtpInterface($request){
        try{
            $otpDB =Otp::where('otp_code' , $request['otp_code'])->first();
            return $otpDB;
        }catch(\Exception $error){
            return $error->getMessage();
        }

        
        // return response()->json([
        //     "otp_code" => $otpDB
        // ]);
    }
}
