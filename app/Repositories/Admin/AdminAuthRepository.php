<?php

namespace App\Repositories\Admin;

use App\Models\Admin;
use App\Interfaces\Admin\AdminAuthInterface;
use App\Models\Otp;
use Illuminate\Support\Facades\Hash;

class AdminAuthRepository implements AdminAuthInterface
{

    public function __construct()
    {
        //
    }

    public function MethodLoginInterface($request)
    {
        // اهم حاجة لحد دلوقت و هي ان عرفت ازاي اخد اخد من المستخدم اي قيمة مش مجبر علي قيمة واحدة و القيمة ال اخدها اقدر اعمل بيها ال كويري ال انا عايزها 
        $adminData = Admin::where("phone", $request['login'])
            ->orWhere('email', $request['login'])->first();

        if (!$adminData || !Hash::check($request['password'], $adminData['password'])) {
            return null;
        }

        $otp_code = rand(100000, 999999);
        $otp_data = Otp::create([
            "admin_id"   => $adminData['id'],
            "otp_code"   => $otp_code,
            "expires_at" => now()->addMinutes(2),
        ]);

        $isPhone = preg_match('/^[0-9]{10,15}$/' , $request['login']);
        if($isPhone){
            // هنا المفروض ان هنبعت ل حدث ارسال الرسائل بستخدتم العاتف
            return [
                "data" => $otp_code,
                "message" => "The code has been sent to your phone."
            ];
        }else{
            return [
            // هنا المفروض ان هبعت ل حدث ارسال الرسائل بستخدام ال ايميل
                "data" => $otp_code,
                "message" => "The code has been sent to your email."
            ];
        }
    }
}
