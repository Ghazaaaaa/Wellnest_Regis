<div>
    <div class="form-header mb-4">
        <span class="badge bg-dark mb-2 px-3 py-1">REGISTRATION FORM</span>
        <h1>INDONESIA HALAL EXPO</h1>
    </div>
    <form id="addNewRegistration" method="POST" action={{route('visitor.register')}}>
        @csrf
        @method("POST")
        <div class="mb-3">
            <label for="namaLengkap" class="form-label"><b>Name</b></label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                value="{{ old('name') }}" required>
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
        <div class="mb-3">
            <div style="display: flex; flex-direction: row; gap: 10px;">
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
                    <input type="tel" class="form-control @error('phone_number') is-invalid @enderror"
                        id="phone_number" name="phone_number" value="{{ old('phone_number') }}" required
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
</div>