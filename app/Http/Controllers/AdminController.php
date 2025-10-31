<?php

namespace App\Http\Controllers;

use App\Http\Requests\Admin\AdminAuthRequest;
use App\Http\Requests\Admin\AdminAuthResendOtpRequest;
use App\Http\Requests\Admin\AdminOtpRequest;
use App\Services\Admin\AdminAuthResendOtpService;
use App\Services\Admin\AdminAuthService;
use App\Services\Admin\AdminOtpService;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    public function __construct(protected AdminAuthService $adminAuthService , protected AdminOtpService $adminOtpService , protected AdminAuthResendOtpService $adminAuthResendOtpService){

        
    }
    
    public function login(AdminAuthRequest $request){
        $request = $request->validated();
        $returnDataFromRepository = $this->adminAuthService->MethodLoginInterface($request);
        try{
            return response()->json([
                "success" => true,
                "data" => $returnDataFromRepository,
            ] , 200);
        }catch(\Exception $error){
            return response()->json([
                "success" => false ,
                "message" => $error->getMessage(),
            ] , 500);
        } 

    }

    public function otp(AdminOtpRequest $request){
        $requestValidate = $request->Validated();
        $returnDataFromService = $this->adminOtpService->methodAdminOtpInterface($requestValidate);
        return response()->json([
            "success"=> true ,
            "message" => "Otp success",
            "otp_data" => $returnDataFromService,
        ] , 200);
    }

    public function resendOtp(AdminAuthResendOtpRequest $request){
        $requestValidate = $request->validated();
        $returnDataFromService=$this->adminAuthResendOtpService->methodResendOtpInterface($requestValidate);
        return response()->json([
            "success"=>true,
            "message" => "The OTP has been resent.",
            "otp_code" => $returnDataFromService,
        ],200);
    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            "success" => true ,
            "message" =>"logout successful",
        ] , 200);
    }
}
