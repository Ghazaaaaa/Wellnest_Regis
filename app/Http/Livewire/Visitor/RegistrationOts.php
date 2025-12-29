<?php

namespace App\Http\Livewire\Visitor;

use App\Jobs\SendVisitorQrJob;
use App\Models\VisitorOrder;
use App\Models\VisitorOrderDetail;
use App\Models\VisitorOrderStatus;
use App\Models\VisitorProduct;
use App\Models\VisitorVisitorQr;
use App\Services\VisitorService;
use Database\Seeders\VisitorQr;
use DB;
use Exception;
use Livewire\Component;
use Log;
use Nnjeim\World\Models\Country;
use Illuminate\Validation\Rule;
use App\Models\Visitor;
use Session;

class RegistrationOts extends Component
{
    public $visitor = null;

    private $defaultCountry = "Indonesia";
    public $step = 1; // Langkah aktif dalam wizard
    public $tickets = [];
    public $countries = [];
    public $orders = null;
    public $selectedCountryInPhoneCode = null;
    public $phoneCode = '';

    public $visitorTicketIds = [];
    public $captcha;

    public $submitTicketError = null;



    // Variable for step 2 (Ticket selection)
    public $totalPrice = 0;
    // End of Variable for step 2 (Ticket selection)
    public $paymentMethods = ['Bank Transfer', 'Credit Card', 'E-Wallet'];

    public $qrCodeData = null; // Untuk menyimpan data QR code yang akan ditampilkan di step 2
    public array $formData = [
        'name' => '',
        'email' => '',
        'country_code' => '',
        'phone_number' => '',
        'entered_captcha' => '',
    ];

    public $alreadyRegistered = false; // Indikator sudah pernah mendaftar
    public $alreadyRegisteredOnline = false; // Indikator sudah pernah registrasi online hari ini

    public function mount()
    {
        $this->generateCaptcha();
        $this->loadCountries();
        $this->loadTickets();

        $defaultPhoneCode = Country::select('id', 'phone_code')
            ->firstWhere('name', $this->defaultCountry)
            ->id;
        $this->selectedCountryInPhoneCode = $defaultPhoneCode ?? null;
        $this->selectCountryInPhoneCode();

    }

    public function generateCaptcha()
    {
        $this->captcha = app(\App\Http\Controllers\CaptchaController::class)->generateCaptcha();
    }

    public function loadCountries()
    {
        if (empty($this->countries)) {
            $this->countries = Country::select('id', 'name', 'phone_code')->orderBy('name')->get();
        }

    }

    public function loadTickets()
    {
        $tickets = VisitorProduct::all();
        $this->tickets = $tickets;
    }

    public function selectCountryInPhoneCode()
    {
        $country = Country::find($this->selectedCountryInPhoneCode);
        if ($country) {
            $this->formData['country_code'] = $country->phone_code;
        }
    }

    public function nextStep()
    {
        $this->resetErrorBag();
        $this->resetValidation();
        $this->step++;
    }

    public function previousStep()
    {
        $this->resetErrorBag();
        $this->resetValidation();
        $this->step--;
        if ($this->step == 1) {
            $this->formData['entered_captcha'] = '';
            $this->qrCodeData = null;
            $this->visitor = null;
        }
    }

    public function refreshVisitorTicket()
    {
        $this->loadTickets();
        if ($this->visitor != null) {
            $orders = VisitorOrder::with(['visitorOrderDetails.visitorProduct'])->where('visitor_id', '=', $this->visitor->id)->get();
            Log::info("order diload");
            $this->orders = $orders;

            $visitorTicketIds = [];
            foreach ($orders as $order) {
                foreach ($order->visitorOrderDetails as $visitorOrderDetail) {
                    array_push($visitorTicketIds, $visitorOrderDetail->visitorProduct->id);
                }
            }
            $this->visitorTicketIds = $visitorTicketIds;
        }
        $this->submitTicketError = null;
    }

    public function validateStep()
    {
        $rules = [];
        if ($this->step == 1) {
            $rules = [
                'formData.name' => 'required|string|min:3|max:200',
                'formData.email' => 'required|email:rfc,dns|max:100',
                'formData.country_code' => 'required',
                'formData.phone_number' => [
                    'required',
                    'numeric',
                    'digits_between:7,13',
                ],
                'formData.entered_captcha' => 'required',
            ];
        }
        $this->validate($rules);
    }

    public function submitFormRegister()
    {
        try {
            $this->validateStep();
            $resetCaptcha = function () {
                Session::forget('captcha_code');
                $this->generateCaptcha();
                $this->formData['entered_captcha'] = '';
            };

            if ($this->formData['entered_captcha'] !== Session::get('captcha_code')) {
                $this->addError('captcha', 'Captcha is incorrect. Please try again.');
                $resetCaptcha();
                return;
            }

            // Cari tiket untuk hari ini
            $today = now()->toDateString();
            $ticket = \App\Models\VisitorProduct::where('valid_date', $today)->first();
            if (!$ticket) {
                $this->addError('general_error', 'No ticket available for today.');
                $resetCaptcha();
                return;
            }

            // Cek apakah visitor sudah ada
            $visitor = \App\Models\Visitor::where('email', $this->formData['email'])->first();
            if ($visitor) {
                // Cek apakah sudah ada order ONLINE untuk tiket hari ini (bukan OTS)
                $orderOnline = 
                    \App\Models\VisitorOrder::where('visitor_id', $visitor->id)
                    ->whereHas('visitorOrderDetails', function($q) use ($today) {
                        $q->whereHas('visitorProduct', function($q2) use ($today) {
                            $q2->where('valid_date', $today);
                        })
                        ->whereHas('visitorVisitorQr', function($q3) {
                            $q3->where('is_ots', false)->orWhereNull('is_ots');
                        });
                    })
                    ->latest()
                    ->first();
                if ($orderOnline) {
                    // Ambil order detail untuk tiket hari ini
                    $orderDetail = $orderOnline->visitorOrderDetails()
                        ->whereHas('visitorProduct', function($q2) use ($today) {
                            $q2->where('valid_date', $today);
                        })
                        ->first();
                    if ($orderDetail) {
                        $visitorVisitorQr = \App\Models\VisitorVisitorQr::where('visitor_order_detail_id', $orderDetail->id)->first();
                        if ($visitorVisitorQr) {
                            $qr = \App\Models\VisitorQr::find($visitorVisitorQr->visitor_qr_id);
                            $this->qrCodeData = [
                                'qr' => $qr,
                                'order' => $orderOnline,
                                'ticket' => $ticket,
                            ];
                            $this->visitor = $visitor;
                            $this->alreadyRegisteredOnline = true;
                            $this->alreadyRegistered = false;
                            Session::forget('captcha_code');
                            $this->generateCaptcha();
                            $this->formData['entered_captcha'] = '';
                            $this->nextStep();
                            return;
                        }
                    }
                }
                // Cek apakah sudah ada order OTS untuk hari ini
                $orderOts = \App\Models\VisitorOrder::where('visitor_id', $visitor->id)
                    ->whereDate('created_at', $today)
                    ->whereHas('visitorOrderDetails.visitorVisitorQr', function($q) {
                        $q->where('is_ots', true);
                    })
                    ->where('total_price', $ticket->price)
                    ->latest()
                    ->first();
                if ($orderOts) {
                    $orderDetail = $orderOts->visitorOrderDetails()->where('visitor_product_id', $ticket->id)->first();
                    if ($orderDetail) {
                        $visitorVisitorQr = \App\Models\VisitorVisitorQr::where('visitor_order_detail_id', $orderDetail->id)->first();
                        if ($visitorVisitorQr) {
                            $qr = \App\Models\VisitorQr::find($visitorVisitorQr->visitor_qr_id);
                            $this->qrCodeData = [
                                'qr' => $qr,
                                'order' => $orderOts,
                                'ticket' => $ticket,
                            ];
                            $this->visitor = $visitor;
                            $this->alreadyRegistered = true;
                            $this->alreadyRegisteredOnline = false;
                            Session::forget('captcha_code');
                            $this->generateCaptcha();
                            $this->formData['entered_captcha'] = '';
                            $this->nextStep();
                            return;
                        }
                    }
                }
            }

            // Jika belum pernah mendaftar hari ini, buat visitor/order/QR baru (OTS)
            $visitor = \App\Models\Visitor::firstOrCreate(
                ['email' => $this->formData['email']],
                [
                    'name' => $this->formData['name'],
                    'country_code' => $this->formData['country_code'],
                    'phone' => $this->formData['phone_number'],
                ]
            );
            $this->visitor = $visitor;

            \DB::beginTransaction();
            do {
                $regNo = random_int(10000000, 99999999);
            } while (\App\Models\VisitorOrder::where('registration_number', $regNo)->exists());

            $visitorOrder = \App\Models\VisitorOrder::create([
                'visitor_id' => $visitor->id,
                'registration_number' => $regNo,
                'visitor_order_status_id' => \App\Models\VisitorOrderStatus::VISITOR_ORDER_STATUS['unpaid'],
                'total_price' => $ticket->price,
            ]);

            $visitorOrderDetail = \App\Models\VisitorOrderDetail::create([
                'visitor_order_id' => $visitorOrder->id,
                'visitor_product_id' => $ticket->id,
            ]);

            $availableQr = \App\Models\VisitorQr::whereNotIn('id', function ($query) {
                $query->select('visitor_qr_id')->from('visitor_visitor_qrs');
            })
                ->orderBy('index', 'asc')
                ->lockForUpdate()
                ->first();

            if (!$availableQr) {
                \DB::rollBack();
                $this->addError('general_error', 'No available QR code.');
                $resetCaptcha();
                return;
            }

            $visitorVisitorQr = \App\Models\VisitorVisitorQr::create([
                'visitor_id' => $visitor->id,
                'visitor_order_id' => $visitorOrder->id,
                'visitor_order_detail_id' => $visitorOrderDetail->id,
                'visitor_qr_id' => $availableQr->id,
                'email_sent_at' => now(),
                'is_ots' => true,
            ]);

            \DB::commit();

            $this->qrCodeData = [
                'qr' => $availableQr,
                'order' => $visitorOrder,
                'ticket' => $ticket,
            ];
            $this->alreadyRegistered = false;
            $this->alreadyRegisteredOnline = false;
            Session::forget('captcha_code');
            $this->generateCaptcha();
            $this->formData['entered_captcha'] = '';
            $this->nextStep();
        } catch (\Exception $e) {
            \DB::rollBack();
            $this->addError('general_error', 'Registration failed: ' . $e->getMessage());
        }
    }

    public function submitFormRegisteredLegacy()
    {
        try {
            // Cek apakah visitor sudah terdaftar
            $visitor = Visitor::firstWhere([
                'email' => $this->formData['email_registered'],
            ]);

            if ($visitor == null) {
                $this->addError('email_registered', 'Email Not Registered, please register!');
                return;
            } else {
                $rules = [
                    'formData.email_registered' => 'required|email:rfc,dns',
                ];
                $this->validate($rules);
            }

            $this->visitor = $visitor;
            Session::forget('captcha_code');
            $this->generateCaptcha();
            $this->formData['entered_captcha'] = '';
            $this->nextStep();

        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->generateCaptcha();
            $this->formData['entered_captcha'] = '';
            throw $e;
        }
    }

    // Function for step 2 (Ticket selection)
    public function calculateTotalPrice()
    {
        $this->totalPrice = 0;
        $tickets = VisitorProduct::whereIn('id', $this->formData['ticket_ids'])->get();
        $this->totalPrice = $tickets->sum('price');
    }

    public function updatedFormDataTicketIds()
    {
        $this->calculateTotalPrice();
    }

    public function submitFormTicket()
    {
        $this->validateStep();
        $visitor = $this->visitor;

        $loginVisitor = null;
        try {
            $productIds = [];
            $productNames = [];
            DB::beginTransaction();
            if ($visitor == null) {
                $visitor = Visitor::create([
                    'name' => $this->formData['name'],
                    'email' => $this->formData['email'],
                    'country_code' => $this->formData['country_code'],
                    'phone' => $this->formData['phone_number'],
                ]);
                $this->visitor = $visitor;
            }

            do {
                $regNo = random_int(10000000, 99999999);
            } while (VisitorOrder::where('registration_number', $regNo)->exists());

            $visitorOrder = VisitorOrder::create([
                'visitor_id' => $visitor->id,
                'registration_number' => $regNo,
                'visitor_order_status_id' => VisitorOrderStatus::VISITOR_ORDER_STATUS['unpaid'],
                'total_price' => $this->totalPrice,
            ]);

            foreach ($this->formData['ticket_ids'] as $ticketId) {
                $visitorOrderDetail = VisitorOrderDetail::create([
                    'visitor_order_id' => $visitorOrder->id,
                    'visitor_product_id' => $ticketId,
                ]);
                array_push($productIds, $visitorOrderDetail->visitor_product_id);
                array_push($productNames, array_search($visitorOrderDetail->visitor_product_id, \App\Models\VisitorProduct::VISITOR_PRODUCT));
            }
            // QR Code to this user

            $ticketCount = count($visitorOrder->visitorOrderDetails);


            $availableQrs = \App\Models\VisitorQr::whereNotIn('id', function ($query) {
                $query->select('visitor_qr_id')->from('visitor_visitor_qrs');
            })
                ->orderBy('index', 'asc')
                ->lockForUpdate()
                ->limit($ticketCount)
                ->get();


            if ($availableQrs->count() < $ticketCount) {
                throw new Exception('Not enough available QR codes to assign.');
            }

            foreach ($visitorOrder->visitorOrderDetails as $index => $detail) {
                $visitorVisitorQr = VisitorVisitorQr::with(['visitor', 'visitorOrderDetail.visitorProduct', 'visitorQr', 'visitorOrder'])->create([
                    'visitor_id' => $visitorOrder->visitor->id,
                    'visitor_order_id' => $visitorOrder->id,
                    'visitor_order_detail_id' => $detail->id,
                    'visitor_qr_id' => $availableQrs[$index]->id,
                ]);
                // Send email to user
                dispatch(new SendVisitorQrJob($visitorVisitorQr));
                // End of send email to user
            }
            // End of QR Code to this user
            DB::commit();

            $this->visitor = $visitor;
            $this->nextStep();
        } catch (Exception $e) {
            $this->addError('checkout_error', 'Checkout Failed. Please try again later.');
            // $this->submitTicketError = "(Internal Server Error) Checkout Failed. Please try again later".
            $this->submitTicketError = $e->getMessage() .
                DB::rollBack();
        }
    }

    // End of Function for step 2 (Ticket selection)

    // Function for step 3 (Payment)
    public function createNewOrder()
    {
        $this->previousStep();
    }
    // End of Function for step 3 (Payment)




    public function render()
    {
        return view('visitor.livewire.registration-ots', [
            'qrCodeData' => $this->qrCodeData,
        ]);
    }

    public function messages()
    {
        return [
            'formData.name.required' => 'Full name is required.',
            'formData.name.string' => 'Full name must be a valid text.',
            'formData.name.min' => 'Full name must be at least 3 characters long.',
            'formData.name.max' => 'Full name must not exceed 200 characters.',

            'formData.email.required' => 'Email address is required.',
            'formData.email.email' => 'Please enter a valid email address.',
            'formData.email.max' => 'Email address must not exceed 100 characters.',
            'formData.email.unique' => 'Email already registered.',

            'formData.country_code.required' => 'Country code is required.',

            'formData.phone_number.required' => 'Phone number is required.',
            'formData.phone_number.numeric' => 'Phone number must contain only numbers.',
            'formData.phone_number.digits_between' => 'Phone number must be between 7 and 13 digits.',
            'formData.phone_number.unique' => 'This phone number is already registered.',

            'formData.entered_captcha.required' => 'Captcha verification is required.',

            'formData.ticket_ids.min' => "Please select at least one ticket.",
            'formData.ticket_ids.required' => "Please select at least one ticket.",

            'formData.email_retype.required' => "Please re-enter your email.",
            'formData.email_retype.email' => 'Please enter a valid email address.',
            'formData.email_retype.same' => "The confirmation email does not match.",

            'formData.email_registered.required' => 'Email address is required.',
            'formData.email_registered.email' => 'Please enter a valid email address.',
        ];
    }

}
