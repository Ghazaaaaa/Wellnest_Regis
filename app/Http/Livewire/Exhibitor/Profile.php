<?php

namespace App\Http\Livewire\Exhibitor;

use App\Models\BusinessSector;
use App\Models\Customer;
use Auth;
use Livewire\Component;
use Log;
use Nnjeim\World\Models\City;
use Nnjeim\World\Models\Country;
use Nnjeim\World\Models\State;
use Storage;

class Profile extends Component
{
    public $countries = [];
    public $states = [];

    public $cities = [];
    public $businessSectors = [];


    public $selectedCountryInPhoneCode = null;
    public $selectedCompanyCountry = null;
    public $selectedCompanyState = null;
    public $selectedCompanyCity = null;
    public $phoneCode = '';

    public $selectedCompanyBusinessSector = null;

    public $companyCountry = null;

    public $companyState = null;

    public $companyCity = null;
    public $companyBussinessSector = null;


    public $isDropdownOpen = false;


    public array $formData = [];

    public function mount()
    {
        $user = Auth::user();
        $customer = Customer::firstWhere('user_id', '=', $user->id);

        $this->formData = [
            'name' => $user->name,
            'email' => $user->email,
            'country_phone_code_id' => $customer->country_phone_code_id ?? '',
            'phone' => $customer->phone ?? null,
            'company_name' => $customer->company_name ?? '',
            'company_business_sector' => $customer->company_business_sector ?? '',
            'company_website' => $customer->company_website ?? '',
            'company_address' => $customer->company_address ?? '',
            'company_social_media' => $customer->company_social_media ?? '',
            'business_card' => $customer->business_card ?? null,
            'product_catalog' => $customer->product_catalog ?? null
        ];

        if($customer->country_phone_code_id != null){
            $this->loadCountries();
            $this->selectedCountryInPhoneCode = $customer->country_phone_code_id;
            $this->selectCountryInPhoneCode();
        }

        if ($customer->country_id != null) {
            $this->loadCountries();
            $this->selectedCompanyCountry = $customer->country_id;
            $this->selectCompanyCountry();

            if ($customer->state_id != null) {
                $this->loadStates();
                $this->selectedCompanyState = $customer->state_id;
                $this->selectCompanyState();
            }

            if ($customer->city_id != null) {
                $this->loadCities();
                $this->selectedCompanyCity = $customer->city_id;
                $this->selectCompanyCity();
            }
        }

        if($customer->business_sector_id != null) {
            $this->loadBusinessSectors();
            $this->selectedCompanyBusinessSector = $customer->business_sector_id;
            $this->selectCompanyBusinessSector();
        }
    }


    public function loadCountries()
    {
        if (empty($this->countries)) {
            $this->countries = Country::select('id', 'name', 'phone_code')->orderBy('name')->get();
        }
    }
    public function loadStates()
    {
        if ($this->companyCountry != null) {
            $this->states = State::select('id', 'name')->where('country_id', $this->companyCountry)->orderBy('name')->get();
        }
    }

    public function loadCities()
    {
        if ($this->companyState != null) {
            $this->cities = City::select('id', 'name')->where('state_id', $this->companyState)->orderBy('name')->get();
        }
    }


    public function loadBusinessSectors()
    {
        $this->businessSectors = BusinessSector::select('id', 'name')->orderBy('id')->get();
        ;
    }

    public function selectCountryInPhoneCode()
    {
        $country = Country::find($this->selectedCountryInPhoneCode);
        if ($country) {
            $this->phoneCode = $country->phone_code;
            // reset state and city
            $this->companyState = null;
            $this->companyCity = null;
        }
    }
    public function selectCompanyCountry()
    {
        $country = Country::find($this->selectedCompanyCountry);
        if ($country) {
            $this->companyCountry = $country->id;

            // Reset state dan city
            $this->selectedCompanyState = null;
            $this->selectedCompanyCity = null;
            $this->companyState = null;
            $this->companyCity = null;

            // Kosongkan daftar state dan city
            $this->states = [];
            $this->cities = [];
        }
    }
    public function selectCompanyState()
    {
        $state = State::find($this->selectedCompanyState);
        if ($state) {
            $this->companyState = $state->id;
            // Reset city
            $this->selectedCompanyCity = null;
            $this->companyCity = null;

            // Kosongkan daftar state dan city
            $this->cities = [];
        }
    }

    public function selectCompanyCity()
    {
        $city = City::find($this->selectedCompanyCity);
        if ($city) {
            $this->companyCity = $city->id;
        }
    }

    public function selectCompanyBusinessSector()
    {
        $businessSector = BusinessSector::find($this->selectedCompanyBusinessSector);
        if ($businessSector) {
            $this->companyBussinessSector = $businessSector->id;
        }
    }

    public function render()
    {
        return view('exhibitor.livewire.profile');

    }
}