<?php

namespace App\Services\Admin;

use App\Interfaces\Admin\AdminOtpInterface;

class AdminOtpService implements AdminOtpInterface
{
    /**
     * Create a new class instance.
     */
    protected $sentDataFromServiceToRepositoryByInterface;
    public function __construct(protected AdminOtpInterface $adminOtpInterface)
    {
        $this->sentDataFromServiceToRepositoryByInterface = $adminOtpInterface;
    }

    public function methodAdminOtpInterface($request){
        $returnDataFromRepository = $this->sentDataFromServiceToRepositoryByInterface->methodAdminOtpInterface($request);
        if(!$returnDataFromRepository){
            throw new \Exception("invalid Otp expired");
        }
        if(now()->greaterThan($returnDataFromRepository->expires_at)){
            $returnDataFromRepository->delete();
            return null;
        }else{
            $admin = $returnDataFromRepository->Admin;
            $token = $admin->createToken('auth_token')->plainTextToken;
            return $token;
        }
    }
}
