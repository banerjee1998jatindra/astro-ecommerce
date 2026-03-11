<?php

namespace App\Integrations;

class LocationService extends ApiClient
{
    public function getStateList(array $data)
    {
        return $this->post('get-state-list', $data);
    }

    public function getCityList(array $data)
    {
        return $this->post('get-city-list', $data);
    }

    public function getCountryList()
    {
        return $this->get('get-country-list');
    }
}
