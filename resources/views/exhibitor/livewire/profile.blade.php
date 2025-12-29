<div>
  <div class="row justify-content-center">
    <div class="col-lg-9">
      <div class="faq-question-form">
        <div class="section-head">
          <h2>Company Profile</h2>
          @if(session('update-profile-success'))
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                  {{ session('update-profile-success') }}
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
          @endif

          @if ($formData['phone'] == null)
          <div class="alert alert-warning mt-3" role="alert">
            To place an order, please complete the information below.
          </div>
          @else
          <div class="alert alert-success mt-3" role="alert">
            You can book booth in 'Booth' menu.
          </div>
          @endif
          <form id="profile-form">
            @method('PUT')
            @csrf
            <div class="row">
              <div class="col-lg-6">
                <div class="primary-input-group" style="text-align: start">
                  <label for="name" class="form-label">{{ __('NAME') }}</label>
                  <input  type="text" id="name" placeholder="Enter Full Name" wire:model="formData.name" disabled> 
                </div>
              </div>
              <div class="col-lg-6">
                <div class="d-flex">
                  <div class="col me-3">
                    <div class="primary-input-group" style="text-align: start">
                      <label for="country_phone_code_id" class="form-label">{{ __('COUNTRY CODE') }}</label>
                      <select class="custom-form" name="country_phone_code_id" id="country_phone_code_id"
                        wire:focus="loadCountries" wire:model="selectedCountryInPhoneCode"
                        wire:change="selectCountryInPhoneCode">
                        <option value="">Select Country</option>
                        @foreach($countries as $country)
              <option value="{{ $country->id }}">+{{ $country->phone_code }} - {{ $country->name }}</option>
            @endforeach
                      </select>
                    </div>

                  </div>
                  <div class="col">
                    <div class="primary-input-group" style="text-align: start">
                      <label for="phone" class="form-label">{{ __('PHONE NUMBER') }}</label>
                      <input class="custom-form" type="tel" name="phone" id="phone" placeholder="Phone" wire:model="formData.phone">
                    </div>
                  </div>
                </div>
                <p class="fw-bolder">*Ensure that the phone number is connected to WhatsApp.</p>
              </div>
              <div class="col-lg-6">
                <div class="primary-input-group" style="text-align: start">
                  <label for="company_name" class="form-label">{{ __('NAME OF COMPANY') }}</label>
                  <input class="custom-form" type="text" name="company_name" id="company_name" placeholder="Company Name" wire:model="formData.company_name">
                </div>
              </div>
              <div class="col-lg-6">
                <div class="primary-input-group" style="text-align: start">
                  <label for="company_business_sector" class="form-label">{{ __('BUSINESS SECTOR') }}</label>
                  <select class="custom-form" name="company_business_sector" id="company_business_sector"
                  wire:focus="loadBusinessSectors" wire:model="selectedCompanyBusinessSector"
                        wire:change="selectCompanyBusinessSector">
                  >
                    <option value="">-Select Business Sector-</option>
                    @foreach ($businessSectors  as $businessSector)
                      <option value="{{ $businessSector->id }}">{{ $businessSector->name }}</option>
                    @endforeach
                    
                  </select>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="primary-input-group" style="text-align: start">
                  <label for="company_website" class="form-label">{{ __('COMPANY WEBSITE') }}</label>
                  <input class="custom-form" type="text" name="company_website" id="company_website" placeholder="Example : www.mycompany.com" wire:model="formData.company_website">
                </div>
              </div>
              <div class="col-lg-6">
                <div class="primary-input-group" style="text-align: start">
                  <label for="company_email" class="form-label">{{ __('EMAIL') }}</label>
                  <input class="custom-form" type="email" id="company_email" disabled wire:model="formData.email">
                </div>
              </div>
              <div class="col-lg-12">
                <div class="primary-input-group" style="text-align: start">
                  <label for="company_address" class="form-label">{{ __('COMPANY ADDRESS') }}</label>
                  <textarea name="company_address" id="company_address" cols="30" rows="7" wire:model="formData.company_address"
                    placeholder="Example : ..."></textarea>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="primary-input-group" style="text-align: start">
                  <label for="country_id" class="form-label">{{ __('COUNTRY') }}</label>
                  <select class="custom-form" name="country_id" id="country_id" wire:focus="loadCountries"
                    wire:model="selectedCompanyCountry" wire:change="selectCompanyCountry">
                    <option value="">-Select Country-</option>
                    @foreach($countries as $country)
            <option value="{{ $country->id }}"> {{ $country->name }}</option>
          @endforeach
                  </select>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="primary-input-group" style="text-align: start">
                  <label for="state_id" class="form-label">{{ __('STATE') }}</label>
                  <select class="custom-form" name="state_id" id="state_id" wire:focus="loadStates"
                    wire:model="selectedCompanyState" wire:change="selectCompanyState">
                    <option value="">-Select States-</option>
                    @foreach($states as $state)
            <option value="{{ $state->id }}"> {{ $state->name }}</option>
          @endforeach
                  </select>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="primary-input-group" style="text-align: start">
                  <label for="city_id" class="form-label">{{ __('CITY') }}</label>
                  <select class="custom-form" name="city_id" id="city_id" wire:focus="loadCities"
                    wire:model="selectedCompanyCity" wire:change="selectCompanyCity">
                    <option value="">-Select City-</option>
                    @foreach($cities as $city)
            <option value="{{ $city->id }}"> {{ $city->name }}</option>
          @endforeach
                  </select>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="primary-input-group" style="text-align: start">
                  <label for="company_social_media" class="form-label">{{ __('COMPANY SOCIAL MEDIA') }}</label>
                  <input class="custom-form" type="name" name="company_social_media" id="company_social_media" placeholder="Instagram/Linkedin/Twitter" wire:model="formData.company_social_media">
                </div>
              </div>
              <div class="col-lg-6">
                <div class="primary-input-group" style="text-align: start">
                  <label for="business_card" class="form-label">{{ __('BUSINESS CARD') }}</label>
                  <input class="custom-form" type="file" name="business_card" id="business_card">
                  @if ($formData['business_card'])
                    <p>Current Business Card: 
                        <a id="current_business_card" href="{{ route('exhibitor.exhibitor-file', ['filename' => $formData['business_card'], 'folder' => 'business_cards']) }}" target="_blank">View File</a>
                      </p>
                      @endif
                      <p>Max : 3 Mb (pdf/jpg/jpeg/png)</p>
                    </div>
                  </div>
                  <div class="col-lg-6">
                    <div class="primary-input-group" style="text-align: start">
                      <label for="product_catalog" class="form-label">{{ __('PRODUCT CATALOG') }}</label>
                      <input class="custom-form" type="file" name="product_catalog" id="product_catalog">
                    @if ($formData['product_catalog'])
                    <p> Current Product Catalog:
                      <a id="current_product_catalog" href="{{ route('exhibitor.exhibitor-file', ['filename' => $formData['product_catalog'], 'folder' => 'product_catalogs']) }}" target="_blank">View File</a>
                    </p>
                    @endif
                  <p>Max : 3 Mb (pdf/jpg/jpeg/png)</p>
                </div>
              </div>
              <div id="alert-container" style="margin-top: 50px"></div>
              <div class="submit-btn">
                <button type="submit" class="primary-submit">Save</button>
              </div>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
  @routes
  <script src={{asset('js/exhibitor/profile.js')}}></script>
  <script src={{asset('js/jquery-3.6.0.min.js')}}></script>
  <script>
    initProfileJS();
  </script>
</div>