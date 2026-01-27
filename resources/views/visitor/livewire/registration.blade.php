{{-- Add this loading modal at the top of your form-box div --}}
{{-- @if($isProcessing)
<div class="loading-overlay" style="
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.9);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    flex-direction: column;
">
    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
    <div class="mt-3 text-center" style="max-width: 300px;">
        <h5 class="text-primary">Processing Registration</h5>
        <p class="text-muted">{{ $processingMessage }}</p>
        <small class="text-muted">Please wait a moment...</small>
    </div>
</div>
@endif --}}

<div class="form-box mt-48" style={{$step == 1 ? '' : 'background-color:whitesmoke'}}>
    @if ($step == 1)
        <div id="stepFormPersonalData">
            <div class="col form-header gap-4 mb-5">
                <img src="{{ asset('images/wellnest-logo-1.png') }}" alt="" width="50%">
                <h2 class="registration-badge">Activity Registration</h2>
            </div>
            <form id="addNewRegistration" wire:submit.prevent="submitFormRegister" wire:loading.attr="disabled">
                @csrf
                <div class="mb-3">
                    <label for="namaLengkap" class="form-label"><b>Name</b></label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                        value="{{ old('name') }}" wire:model.defer="formData.name" required
                        wire:loading.attr="disabled">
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
                        wire:model.defer="formData.email" wire:loading.attr="disabled">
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
                    <label for="email_retype" class="form-label"><b>Re-Enter Email</b></label>
                    <input type="email_retype" class="form-control @error('emailRetype') is-invalid @enderror" id="email_retype" name="email_retype"
                        value="{{old('email_retype')}}" required placeholder="Re-enter your email"
                        wire:model.defer="formData.email_retype" wire:loading.attr="disabled">
                    @error('formData.email_retype')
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
                                wire:change="selectCountryInPhoneCode" wire:loading.attr="disabled">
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
                                wire:model.defer="formData.phone_number" wire:loading.attr="disabled">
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
                            placeholder="Enter Captcha" required wire:model.defer="formData.entered_captcha"
                            wire:loading.attr="disabled">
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
                @if($submitTicketError !=null)
                    <div class="alert alert-danger d-flex align-items-center mt-3" role="alert">
                        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                            <use xlink:href="#exclamation-triangle-fill" />
                        </svg>
                        <div>
                            Internal Server Error, Please Try Again Later!
                        </div>
                    </div>
                @endif
                <div class="text-center">
                    <button
                        type="submit"
                        class="btn btn-kirim"
                        wire:loading.attr="disabled"
                        wire:loading.attr="aria-disabled"
                        wire:target="submitFormRegister"
                    >
                        {{-- Normal state --}}
                        <span wire:loading.remove wire:target="submitFormRegister">
                            NEXT
                        </span>
                        {{-- Loading state (hidden by default to prevent flash) --}}
                        <span
                            wire:loading
                            wire:target="submitFormRegister"
                            style="display: none;"
                        >
                            <span class="spinner-border spinner-border-sm" role="status"></span>
                            Processing...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    @endif
    @if ($step == 2)
        <div id="stepFormTicket">
            <div>
                <button class="btn btn-outline-success " wire:click="previousStep" data-scroll-top>
                    Back
                </button>
            </div>
            <div class="form-header mb-4">
                <span class="badge bg-dark mb-2 px-3 py-1">SELECT TICKET</span>
                <br>
            </div>
            @if ($orders != null)
                <div class="mb-3">
                    <h5 style="margin-block: 0px">Welcome Back! <span class="fw-bold"> {{$visitor->name}} </span></h5>
                    <p class="fw-bold">Your previous order:</p>
                    <div class="card p-3 mb-3">
                        <h5 class="mb-2 fw-bold">
                            <i class="bi bi-info-circle-fill text-primary me-2"></i> Notes
                        </h5>

                        <p class="mb-1 text-muted">
                            <span class="fw-bold mb-3 text-primary"><i class="bi bi-envelope"></i>&nbsp;&nbsp; Scan This Ticket According to the Day </span><br>
                            If you book <span class="fw-bold">more than one ticket</span>, a <span class="fw-bold">single QR
                                code</span> will only be valid for <span class="fw-bold">the date</span> on the tickets you
                                booked.
                        </p>
                    </div>

                    @foreach ($orders as $order)
                        <div class="order-card mb-3">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p class="text-dark fw-bold mb-0 mt-0">Book on:</p>
                                    <p class="text-muted mt-0">{{ date("d-m-Y \\a\\t H:i:s", strtotime($order->created_at)) }}</p>
                                </div>
                                <div>
                                    <p class="text-dark fw-bold mb-0 mt-0">Reg. number:</p>
                                    <!-- Bisa tambahkan nomor registrasinya di sini -->
                                    <p class="text-muted mt-0 text-end">{{ $order->registration_number ?? 'N/A' }}</p>
                                </div>
                            </div>
                            @foreach ($order->visitorOrderDetails as $orderDetail)
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="fw-bolder text-uppercase fs-3" style="margin-block: 0px">
                                            {{$orderDetail->visitorProduct->name}}</h5>
                                        <p class="text-muted small mb-1" style="margin-block: 0px ">
                                            {{$orderDetail->visitorProduct->description}}</p>
                                        <p class="text-muted">
                                            {{$orderDetail->visitorVisitorQr->is_ots ? 'OTS Registration' : 'Online Registration'}}
                                        </p>
                                    </div>
                                    <div>
                                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                                            data-bs-target="#ticket-{{$orderDetail->id}}">
                                            Show QR
                                        </button>
                                        <!-- Modal -->
                                          <div class="modal fade" id="ticket-{{$orderDetail->id}}" tabindex="-1" aria-labelledby="exampleModalLabel"
                                            aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">Ticket QR</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body text-center">
                                                        <div class="card p-2 mt-0 text-start" >
                                                            <h5 class="mb-0 fw-bold">
                                                                <i class="bi bi-info-circle-fill text-primary me-2"></i> Notes
                                                            </h5>

                                                            <p class="mb-1 text-muted">
                                                                Please download or take a screenshot of this QR code
                                                            </p>

                                                            <hr class="my-1">

                                                            <p class="mb-0 text-muted mt-0">
                                                                Silakan unduh atau tangkap layar (screenshot) QR code ini
                                                            </p>
                                                        </div>

                                                        <img
                                                            class="img-fluid mb-3"
                                                            style="max-width: 400px;"
                                                            src="{{ route('visitor.getVisitorQr', ['registrationNumber' => $order->registration_number, 'visitorOrderDetailId' => $orderDetail->id]) }}"
                                                            alt="QR Code">
                                                        <br>
                                                        <a href="{{ route('visitor.getVisitorQr', ['registrationNumber' => $order->registration_number, 'visitorOrderDetailId' => $orderDetail->id, 'download' => 1]) }}"
                                                           class="btn btn-outline-primary mb-3"
                                                           download="QR_{{$orderDetail->visitorProduct->name . "_" . $order->visitor->name . "_" . $order->registration_number }}.png">
                                                            Download QR
                                                        </a>

                                                        <div>
                                                            <h5 class="fw-bold text-uppercase fs-1 mb-0">
                                                                {{ $orderDetail->visitorProduct->name }}
                                                            </h5>
                                                            <p class="text-muted small mb-0 mt-0">
                                                                {{ $orderDetail->visitorProduct->description }}
                                                            </p>
                                                            <h5 class="fs-6">
                                                                {{ $order->visitor->name }}
                                                            </h5>
                                                        </div>

                                                        <p class="text-muted mb-0 ">
                                                            Reg. Number: {{ $order->registration_number }}
                                                        </p>
                                                        <p class="text-muted mb-0 mt-0">
                                                            QR Number: {{ $orderDetail->visitorVisitorQr->visitorQr->index }}
                                                        </p>
                                                    </div>


                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- End of modal --}}
                                    </div>
                                </div>
                                @if (count($order->visitorOrderDetails) > 1)
                                    <hr>
                                @endif
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endif
            @if (count($visitorTicketIds) < 3)
                <form id="addTicket" wire:submit.prevent="submitFormTicket">
                    @if($orders != null)
                        <h3>You can book another ticket!</h3>
                    @endif
                    <h2 class="text-body text-uppercase fw-6 mb-3">Select Tickets :</h2>
                    <div class="d-flex flex-column gap-3">
                        @foreach ($tickets as $ticket)
                            @if (!in_array($ticket->id, $visitorTicketIds))
                                <label class="ticket-card d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="fw-bold text-uppercase fs-3">{{ $ticket->name }}</h5>
                                        <p class="text-muted small mb-1">{{ $ticket->description }}</p>
                                    </div>
                                    <input type="checkbox" class="d-none" wire:model="formData.ticket_ids" value="{{ $ticket->id }}">
                                    <div class="checkbox-indicator"></div>
                                </label>
                            @endif
                        @endforeach

                    </div>
                    <div class="checkout-container mt-3">
                        <div class="checkout-total">
                            <h4 class="fs-6">Total:</h4>
                            {{count($formData['ticket_ids'])}} ticket
                        </div>
                        <button id="checkout-button" class="primary-btn-fill " data-scroll-top type="submit">Book Now</button>
                        <div id="checkout-loading" class="spinner-border text-secondary" role="status" style="display: none">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                    @error('formData.ticket_ids')
                        <div class="alert alert-danger d-flex align-items-center mt-3" role="alert">
                            <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                                <use xlink:href="#exclamation-triangle-fill" />
                            </svg>
                            <div>
                                {{ $message }}
                            </div>
                        </div>
                    @enderror
                    @error('checkout_error')
                    <div class="alert alert-danger d-flex align-items-center mt-3" role="alert">
                        <svg class="bi flex-shrink-0 me-2" width="24" height="24" role="img" aria-label="Danger:">
                            <use xlink:href="#exclamation-triangle-fill" />
                        </svg>
                        <div>
                            {{ $message }}
                        </div>
                    </div>
                @enderror
                </form>
            @endif
        </div>
    @endif
    @if ($step == 3)
        <div id="stepPayment" class="text-center py-5 px-3 px-sm-5">
            @if ($orders != null)
            @foreach ($orders as $order)
                @foreach ($order->visitorOrderDetails->filter(function ($detail) {
                return $detail->visitorProduct->id == 1;
                }) as $orderDetail)

                    <div class="status-card mb-4">

                        {{-- Header --}}
                        <h4 class="fw-bold mb-1" style="color: #0f9d7f;">Registration Successful</h4>
                        <p class="text-muted mb-2">Wellnest Festival 2026</p>

                        {{-- STATUS --}}
                        {{-- @php
                        $qrStatus = $orderDetail->visitorVisitorQr->status ?? null;
                        @endphp

                        @if ($qrStatus === 'Clear')
                        <span class="status-badge success">
                            <i class="bi bi-check-circle-fill"></i> CLEAR
                        </span>

                        @elseif ($qrStatus === 'On Progress')
                        <span class="status-badge warning">
                            <i class="bi bi-hourglass-split"></i> ON PROGRESS
                        </span>

                        @else
                        <span class="status-badge danger">
                            <i class="bi bi-x-circle-fill"></i> UNKNOWN
                        </span>
                        @endif --}}

                        <div class="qr-box my-4">
                            <img
                                class="img-fluid"
                                src="{{ $qrImageUrl }}"
                                alt="QR Code">
                        </div>

                        <div class="info-row">
                            <span class="text-start me-5">Nama</span>
                            <strong class="text-truncate">{{ $visitor->name }}</strong>
                        </div>

                        <div class="info-row">
                            <span class="text-start me-5">Email</span>
                            <strong class="text-truncate">{{ $visitor->email }}</strong>
                        </div>

                        <div class="info-row">
                            <span class="text-start me-5">Registration <br>Number</span>
                            <strong>{{ $order->registration_number }}</strong>
                        </div>

                        <div class="info-row text-center" style="flex-direction: column;">
                            <p>The QR code can be used to participate in the following activities:</p>
                            <ol class="mx-auto mb-3 text-start" style="text-wrap: wrap; list-style-type: disc !important;">
                                {{-- <li>COLOR ANALYSIS BOOTH</li>
                                <li>WELLNESS MASSAGE</li>
                                <li>PHOTO BOOTH</li>
                                <li>FREE MEDICAL CHECK-UP</li>
                                <li>PHYSIOTHERAPY</li>
                                <li>CONCERT</li> --}}
                                @foreach(\App\Models\Activity::all() as $activity)
                                    <li value="{{ $activity->id }}">{{ $activity->name }}</li>
                                @endforeach
                            </ol>
                        </div>

                        {{-- Auto-login Link --}}
                        {{-- <input
                            type="text"
                            class="status-link"
                            id="statusLink"
                            readonly
                            value="{{ $loginLink }}" />

                        <button id="copyStatusBtn" class="btn-primary-outline w-100 mb-2"
                            onclick="copyStatusLink()">
                            Copy Link Status
                        </button> --}}

                        <a
                            href="{{ route('visitor.getVisitorQr', [
                                    'registrationNumber' => $order->registration_number,
                                    'visitorOrderDetailId' => $orderDetail->id,
                                    'download' => 1
                                ]) }}"
                            class="btn-primary-fill w-100 d-block" onmouseover="this.style.color='white'" onmouseout="this.style.color='white'"
                            download="QR_{{ $orderDetail->visitorProduct->name }}{{ $visitor->name }}{{ $order->registration_number }}.png">
                            Download QR Code
                        </a>

                    </div>

                @endforeach
            @endforeach
            @endif
            <!-- <div class="form-header mb-4">
                @if(count($formData['ticket_ids']) != 0)
                    <span class="badge bg-dark mb-2 px-3 py-2 fs-6 shadow-sm">Registration Success</span>
                @endif
                <h2 class="fw-bold text-danger mt-3" style="letter-spacing: 1px;">CNN Indonesia Sustainability Summit 2025</h2>
                <hr class="mx-auto mt-3 mb-4" style="width: 80px; border: 2px solid #CC0000;">
            </div>

            @if(count($formData['ticket_ids']) != 0)
                <h2 class="fw-bold text-success mb-3">Thank You for Your Registration!</h2>
                <h4 class="fw-semibold text-success mb-4">Terima kasih telah mendaftar!</h4>
            @else
                <h2 class="fw-bold text-info mb-1">You Are Already Registered!</h2>
                <h4 class="fw-semibold text-success mb-4">Anda sudah terdaftar!</h4>
            @endif

            <hr>

            <div class="mb-4">
                <p class="fs-5 text-muted mb-1">
                    Your registration for the <b>CNN Indonesia Sustainability Summit 2025</b> has been received.
                </p>
                <p class="fs-6 text-secondary">
                    Pendaftaran Anda untuk <b>CNN Indonesia Sustainability Summit 2025</b> telah kami terima.
                </p>
            </div>

             <hr>

            <div class="mb-4">
                <p class="fs-5 text-muted mb-1">
                    Due to limited capacity, our team will carefully review each registration.
                    Selected participants will receive a <b>confirmation email</b>.
                </p>
                <p class="fs-6 text-secondary">
                    Karena kapasitas terbatas, tim kami akan menyeleksi setiap pendaftar.
                    Peserta yang terpilih akan mendapatkan <b>email konfirmasi</b> kehadiran.
                </p>
            </div>

            <hr>

            <div class="mt-4 mb-4">
                <p class="fs-5 text-dark mb-1">
                    Thank you for your support towards Indonesia’s sustainable development agenda!
                </p>
                <p class="fs-6 text-secondary">
                    Terima kasih atas dukungan Anda terhadap agenda pembangunan berkelanjutan Indonesia!
                </p>
            </div> -->

            {{-- Optional: Tambahkan tombol aksi baru --}}
            {{--
            <button class="btn btn-outline-danger btn-lg mt-3 px-4 py-2 shadow-sm" wire:click="createNewOrder">
                Create New Registration
            </button>
            --}}
        </div>

    @endif
    <style>
        .loading-overlay {
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        input:disabled, select:disabled {
            background-color: #f8f9fa;
            cursor: not-allowed;
        }
    </style>
    <script src={{asset('js/visitor/index.js')}}></script>
    {{-- <script>
    document.addEventListener('DOMContentLoaded', function() {
        const button = document.getElementById('submit-button');
        if (button) {
            const text = button.querySelector('.button-text');
            const spinner = button.querySelector('.button-spinner');

            button.addEventListener('click', function() {
                if (text && spinner) {
                    text.style.display = 'none';
                    spinner.style.display = 'inline';
                }
            });

            // Reset if page reloads or form validation fails
            window.addEventListener('livewire:load', function() {
                if (text && spinner) {
                    text.style.display = 'inline';
                    spinner.style.display = 'none';
                }
            });
        }
    });
    </script> --}}
</div>
