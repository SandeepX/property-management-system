<?php

namespace App\Services;

use App\Models\District;
use App\Http\Resources\DistrictResource;
use App\Http\Resources\MunicipalityResource;
use App\Http\Resources\ProvinceResource;
use App\Models\Municipal;
use App\Models\Province;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AddressService
{
    public function getProvinces(): AnonymousResourceCollection
    {
        return ProvinceResource::collection(Province::all());
    }

    public function getDistricts(): AnonymousResourceCollection
    {
        return DistrictResource::collection(District::all());
    }

    public function getMunicipalities(): AnonymousResourceCollection
    {
        return MunicipalityResource::collection(Municipal::all());
    }
}
