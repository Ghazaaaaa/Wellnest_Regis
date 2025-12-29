<div class="form-box mt-110" style={{$step == 1 ? '' : 'background-color:whitesmoke'}}>
    @if ($step == 1)
        <div id="stepFormPersonalData">
            <div class="form-header" style="margin-bottom: 75px">
                <h2 class="registration-badge">REGISTRATION ON THE SPOT FORM </h2>
            </div>
            <form id="addNewRegistration" wire:submit.prevent="submitFormRegister">
                @csrf
                <div class="mb-3">
                    <label for="namaLengkap" class="form-label"><b>Name</b></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                        value="{{ old('name') }}" wire:model.defer="formData.name" required>
                    @error('formData.name')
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
                        value="{{ old('email') }}" required placeholder="Example : example@gmail.com"
                        wire:model.defer="formData.email">
                    @error('formData.email')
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
                        <div style="width: 45%">
                            <label for="country_code" class="form-label"><b>Country Code</b></label>
                            <select class="form-control" name="country_phone_code_id" id="country_phone_code_id"
                                wire:key="country_select" wire:focus="loadCountries" wire:model="selectedCountryInPhoneCode"
                                wire:change="selectCountryInPhoneCode">
                                <option value="">Select Country</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}">+{{ $country->phone_code }} - {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div style="width: 55%">
                            <label for="noTelepon" class="form-label"><b>Phone Number</b></label>
                            <input type="tel" class="form-control @error('phone_number') is-invalid @enderror"
                                id="phone_number" name="phone_number" value="{{ old('phone_number') }}" required
                                oninvalid="this.setCustomValidity('Pastikan nomor WhatsApp diisi dengan benar')"
                                oninput="this.setCustomValidity(''); if(this.value.length > 13) this.value = this.value.slice(0,13);"
                                pattern="\d{10,13}" title="Pastikan nomor WhatsApp diisi dengan benar"
                                onkeypress="return event.charCode >= 48 && event.charCode <= 57"
                                wire:model.defer="formData.phone_number">
                        </div>
                    </div>
                    @error('formData.phone_number')
                        <div class="alert alert-danger d-flex align-items-center mt-3" role="alert">
                            <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                                <use xlink:href="#exclamation-triangle-fill" />
                            </svg>
                            <div>
                                {{ $message }}
                            </div>
                        </div>
                    @enderror
                    @error('formData.country_code')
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
                    <div style="padding: 10px; text-align: center;">
                        <img class="my-1" src={{route('captcha.get-captcha', ['captchaPath' => $captcha])}} alt="captcha">
                        <input type="text" name="captcha" class="form-control @error('captcha') is-invalid @enderror mt-3"
                            placeholder="Enter Captcha" required wire:model.defer="formData.entered_captcha">
                        @error('formData.captcha')
                            <div class="alert alert-danger d-flex align-items-center mt-3" role="alert">
                                <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                                    <use xlink:href="#exclamation-triangle-fill" />
                                </svg>
                                <div>
                                    {{ $message }}
                                </div>
                            </div>
                        @enderror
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
                @error('general_error')
                    <div class="alert alert-danger d-flex align-items-center mt-3" role="alert">
                        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                            <use xlink:href="#exclamation-triangle-fill" />
                        </svg>
                        <div>
                            {{ $message }}
                        </div>
                    </div>
                @enderror
                <div class="text-center">
                    <button type="submit" class="btn btn-kirim " data-scroll-top>NEXT</button>
                </div>
            </form>
        </div>
    @endif
    @if ($step == 2)
        <div id="stepShowQr">
            <div class="form-header mb-4">
                <span class="badge bg-dark mb-2 px-3 py-1">REGISTRATION SUCCESS</span>
                <h3>Thank you for registering!</h3>
                <br>
            </div>
            @if ($alreadyRegisteredOnline)
                <div class="alert alert-warning text-center mb-3">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Anda sudah registrasi <b>online</b>. Tidak dapat melakukan registrasi OTS.<br>
                    Silakan gunakan QR berikut untuk masuk ke event.
                </div>
            @elseif ($alreadyRegistered)
                <div class="alert alert-info text-center mb-3">
                    <i class="bi bi-info-circle me-2"></i>
                    You have already registered today. This is your ticket QR code.<br>
                    Anda sudah pernah mendaftar hari ini. Berikut QR code tiket Anda.
                </div>
            @endif
            @if ($qrCodeData)
                <div class="card p-3 mb-3 text-center">
                    <h5 class="mb-2 fw-bold">
                        <i class="bi bi-qr-code me-2"></i> Your Ticket QR Code
                    </h5>
                    <p class="mb-1 text-muted">
                        Please download or screenshot this QR code. This is your entry ticket for today.
                    </p>
                    <img class="img-fluid mb-3" style="max-width: 300px; align-self:center"
                        src="{{ route('visitor.getVisitorQr', ['registrationNumber' => $qrCodeData['order']->registration_number, 'visitorOrderDetailId' => $qrCodeData['order']->visitorOrderDetails[0]->id ?? $qrCodeData['order']->id]) }}"
                        alt="QR Code">
                    <br>
                    <a href="{{ route('visitor.getVisitorQr', ['registrationNumber' => $qrCodeData['order']->registration_number, 'visitorOrderDetailId' => $qrCodeData['order']->visitorOrderDetails[0]->id ?? $qrCodeData['order']->id, 'download' => 1]) }}"
                        class="btn btn-outline-primary mb-3" download>
                        Download QR
                    </a>
                    <div>
                        <h5 class="fw-bold text-uppercase fs-1 mb-0">
                            {{ $qrCodeData['ticket']->name }}
                        </h5>
                        <p class="text-muted small mb-0 mt-0">
                            {{ $qrCodeData['ticket']->description }}
                        </p>
                        <h5 class="fs-6">
                            {{ $visitor->name }}
                        </h5>
                    </div>
                    <p class="text-muted mb-0 ">
                        Reg. Number: {{ $qrCodeData['order']->registration_number }}
                    </p>
                    <p class="text-muted mb-0 mt-0">
                        QR Number: {{ $qrCodeData['qr']->index }}
                    </p>
                </div>
            @else
                <div class="alert alert-warning">QR Code not available.</div>
            @endif
            <div class="text-center mt-4">
                <button class="btn btn-outline-success " wire:click="previousStep" data-scroll-top>
                    Back
                </button>
            </div>
        </div>
    @endif
</div>