<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\AddressService;
use Illuminate\Http\JsonResponse;

class AddressController extends Controller
{
    public function __construct(private readonly AddressService $addressService) {}

    public function getAddressDetails(): JsonResponse
    {
        return response()->json([
            'data' => $this->addressService->getProvinces(),
            'error' => false,
            'code' => 200,
        ]);
    }

    public function getMunicipality()
    {
        return $this->addressService->getMunicipalities();
    }
}
