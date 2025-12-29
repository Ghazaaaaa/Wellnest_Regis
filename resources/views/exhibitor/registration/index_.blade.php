@extends('layouts.app')
@section('title')
  Exhibitor Registration - Halal Expo Indonesia
@endsection


@section('styles')
  <link rel="stylesheet" href={{asset('css/exhibitor/index.css')}}>
@endsection


@section('content')
  <!-- ===============  FAQ wrapper start =============== -->
  <div class="form-container mt-110">
    <img class="logo-hei" src={{asset('images/logo_hei_new.png')}} alt="hei_logo">
    <div class="form-box">
    <div class="form-header mb-4">
      <span class="badge bg-dark mb-2 px-3 py-1">EXHIBITOR REGISTRATION FORM</span>
      <h1>INDONESIA HALAL EXPO</h1>
    </div>
    {{-- <img src={{asset('assets/image/logo_dpr.png')}} alt="DPR Logo" class="img-fluid logo-dpr">
    <img src={{asset('assets/image/logo_peoplefest.png')}} alt="People Fest Logo" class="img-fluid logo-peoplefest">
    --}}
    <form id="addNewRegistration" method="POST" action={{route('exhibitor-registration.store')}}>
      @csrf
      @method("POST")
      {{-- Form Separate --}}
      <div class="form-separate">
      {{-- Form Right --}}
      <div class="form-separate-child">
        {{-- Name --}}
        <div class="mb-3">
        <label for="namaLengkap" class="form-label"><b>Full Name</b></label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
          value="{{ old('name') }}" required placeholder="Enter Full Name">
        @error('name')
      <div class="alert alert-danger d-flex align-items-center" role="alert">
        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
        <use xlink:href="#exclamation-triangle-fill" />
        </svg>
        <div>
        {{ $message }}
        </div>
      </div>
    @enderror
        </div>
        {{-- End of name --}}

        {{-- Phone --}}
        <div class="mb-3">
        <div  style="display: flex; flex-direction: row; gap: 10px;">
          <div style="width: 35%">
          <label for="country_code" class="form-label"><b>Country Code</b></label>
          <select name="country_code" id="country_code">
            <option value="+62">🇮🇩 (+62)</option>
            <option value="+1">🇺🇸 (+1)</option>
            <option value="+44">🇬🇧 (+44)</option>
            <option value="+91">🇮🇳 (+91)</option>
            <option value="+81">🇯🇵 (+81)</option>
            <option value="+33">🇫🇷 (+33)</option>
          </select>
          </div>
          <div style="width: 65%">
          <label for="noTelepon" class="form-label"><b>Phone Number</b></label>
          <input type="tel" class="form-control @error('phone_number') is-invalid @enderror" id="phone_number"
            name="phone_number" value="{{ old('phone_number') }}" required
            oninvalid="this.setCustomValidity('Pastikan nomor WhatsApp diisi dengan benar')"
            oninput="this.setCustomValidity(''); if(this.value.length > 13) this.value = this.value.slice(0,13);"
            pattern="\d{10,13}" title="Pastikan nomor WhatsApp diisi dengan benar"
            onkeypress="return event.charCode >= 48 && event.charCode <= 57">
          </div>
        </div>
        @error('phone_number')
      <div class="alert alert-danger d-flex align-items-center mt-3" role="alert">
        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
        <use xlink:href="#exclamation-triangle-fill" />
        </svg>
        <div>
        {{ $message }}
        </div>
      </div>
    @enderror
        </div>
        {{-- End of phone --}}
        {{-- Email --}}
        <div class="mb-3">
        <label for="email" class="form-label"><b>Email</b></label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
          value="{{ old('email') }}" required placeholder="Example : example@gmail.com">
        @error('email')
      <div class="alert alert-danger d-flex align-items-center mt-3" role="alert">
        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
        <use xlink:href="#exclamation-triangle-fill" />
        </svg>
        <div>
        {{ $message }}
        </div>
      </div>
    @enderror
        </div>
        {{-- End of email --}}

        {{-- Job Position --}}
        <div class="mb-3">
        <label for="job_position" class="form-label"><b>Job Position</b></label>
        <select id="job_position" name="job_position">
          <option value="" disabled selected>--Select Job Position--</option>
          <option value="sales_marketing">Sales/Marketing</option>
          <option value="developer_server">Developer/Server</option>
          <option value="designer_content">Designer/Content</option>
          <option value="hr_manager">HR/Manager</option>
          <option value="customer_service">Customer Service</option>
          <option value="accounting_finance">Accounting/Finance</option>
        </select>

        </div>
        {{-- End of job position --}}
        {{-- Company Name --}}
        <div class="mb-3">
        <label for="company_name" class="form-label">Name of Company</label>
        <input type="text" class="form-control" id="company_name" name="company_name" required placeholder="Company Name">
        </div>
        {{-- End of company name --}}
        {{-- Company Business Sector --}}
        <div class="mb-3">
        <label for="company_business_sector" class="form-label">Company Business Sector</label>
        <select name="company_business_sector" id="company_business_sector">
          <option value="" disabled selected>Select Business Sector</option>
          <option value="technology">Technology</option>
          <option value="finance">Finance</option>
          <option value="healthcare">Healthcare</option>
          <option value="education">Education</option>
          <option value="retail">Retail</option>
          <option value="manufacturing">Manufacturing</option>
          <option value="real_estate">Real Estate</option>
          <option value="entertainment">Entertainment</option>
          <option value="logistics">Logistics</option>
          <option value="hospitality">Hospitality</option>
        </select>
        </div>
        {{-- End of company name --}}

      </div>
      {{-- End off form right --}}


      {{-- Form Left --}}
      <div class="form-separate-child">
        {{-- Company Website --}}
        <div class="mb-3">
        <label for="company_website" class="form-label">Company Website</label>
        <input type="text" class="form-control" id="company_website" name="company_website" required placeholder="Example: www.mycompany.com">
        </div>
        {{-- End of Company Website --}}
        {{-- Company Address --}}
        <div class="mb-3">
        <label for="company_address" class="form-label">Company Address</label>
        {{-- <input type="text" class="form-control" id="company_address" name="company_address" required> --}}
        <textarea name="company_address" id="company_address"></textarea>
        </div>
        {{-- End of Company Address --}}
        {{-- Company Social Media --}}
        <div class="mb-3">
          <label for="company_social_media" class="form-label">Company Social Media</label>
          <input type="text" class="form-control" id="company_social_media" name="company_social_media" required placeholder="Instagram/LinkedIn/Twitter">
          </div>
        {{-- End of Company Social Media --}}
        {{-- Business Card --}}
        <div class="mb-3">
          <label for="business_card" class="form-label">Business Card</label>
          <input type="file" class="form-control" required>
          <span style="font-size: 10px; color:rgb(181, 66, 66)">Please provide the file in pdf / png / jpg format with max file size 1 MB.*</span>
          </div>
        {{-- End of Business Card --}}
      </div>
      {{-- End of form Left --}}
    </div>
    {{-- End of Separate Form --}}
    

    <div class="mb-3">
              <label for="Product Catalog" class="form-label">Product Catalog</label>
              <input type="file" class="form-control" required>
              <span style="font-size: 10px; color:rgb(181, 66, 66)">Please provide the file in pdf / png / jpg format with max file size 1 MB.*</span>
    </div>

    
    
    
    <div class="mb-3">
      <div style="border: 1px solid #ccc; padding: 10px; text-align: center;">
      <img class="my-2" src={{asset($captcha)}} alt="captcha">
      <input type="text" name="captcha" class="form-control @error('captcha') is-invalid @enderror"
      placeholder="Enter Captcha" required>
      @error('captcha')
      <div class="alert alert-danger d-flex align-items-center mt-3" role="alert">
      <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
      <use xlink:href="#exclamation-triangle-fill" />
    </svg>
    <div>
      {{ $message }}
    </div>
  </div>
  @enderror
    </div>
   
  </div>
  <span id="alreadyRegistered"></span>
  <button type="submit" class="btn btn-kirim w-100">Register</button>
</form>
  <div class="login" style="text-align: center">
    <p style="color: black">Already Register?  <a href={{route('under-construction')}} style="color: blue">Login</a> </p>
  </div>
</div>
</div>
</div>


@endsection