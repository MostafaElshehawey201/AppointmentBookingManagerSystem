<?php

namespace App\Services\Admin;

use App\Interfaces\Admin\AdminAuthInterface;

class AdminAuthService implements AdminAuthInterface
{
    /**
     * Create a new class instance.
     */
    protected $sentDataFromServiceToRepositoryByInterface;
    public function __construct(AdminAuthInterface $adminAuthInterface)
    {
        $this->sentDataFromServiceToRepositoryByInterface = $adminAuthInterface;
    }


    public function MethodLoginInterface($request){
        return $this->sentDataFromServiceToRepositoryByInterface->MethodLoginInterface($request);
    } 
}
