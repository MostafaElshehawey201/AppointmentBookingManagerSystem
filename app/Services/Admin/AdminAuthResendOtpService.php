<?php

namespace App\Services\Admin;

use App\Interfaces\Admin\AdminAuthResendOtpInterface;

class AdminAuthResendOtpService implements AdminAuthResendOtpInterface
{
    /**
     * Create a new class instance.
     */
    protected $sentDataFromServiceToRepositoryByInterface;
    public function __construct(AdminAuthResendOtpInterface $adminAuthResendOtpInterface)
    {
        $this->sentDataFromServiceToRepositoryByInterface = $adminAuthResendOtpInterface;
    }

    public function methodResendOtpInterface($requestValidate){
        $returnDataFromRepository = $this->sentDataFromServiceToRepositoryByInterface->methodResendOtpInterface($requestValidate);
        return $returnDataFromRepository;
    }
}
