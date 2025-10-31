<?php

namespace App\Repositories\Admin;

use App\Models\Otp;
use App\Models\Admin;
use App\Interfaces\Admin\AdminAuthInterface;
use App\Interfaces\Admin\AdminAuthResendOtpInterface;

class AdminAuthResendOtpRepository implements AdminAuthResendOtpInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function methodResendOtpInterface($requestValidate)
    {
        try {
            $adminData = Admin::where('email', $requestValidate['login'])
                ->orWhere('phone', $requestValidate['login'])->first();
            Otp::where('id' , $adminData['admin_id'])->delete();
            $otp_code = rand(100000, 999999);
            Otp::create([
                "admin_id" => $adminData['id'],
                "otp_code" => $otp_code,
                "expires_at" => now()->addMinutes(2),
            ]);
            return $otp_code;
        } catch (\Exception $error) {
            return [
                "success" => false,
                "message" => $error->getMessage()
            ];
        }
    }
}
