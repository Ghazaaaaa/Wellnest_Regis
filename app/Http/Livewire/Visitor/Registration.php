<?php

namespace App\Http\Livewire\Visitor;

use App\Jobs\SendVisitorQrJob;
use App\Models\VisitorOrder;
use App\Models\VisitorOrderDetail;
use App\Models\VisitorOrderStatus;
use App\Models\VisitorProduct;
use App\Models\VisitorVisitorQr;
use App\Models\Activity;
use App\Models\VisitorActivity;
use App\Services\VisitorService;
use App\Services\VisitorMailerService;
use Database\Seeders\VisitorQr;
use DB;
use Exception;
use Livewire\Component;
use Log;
use Nnjeim\World\Models\Country;
use Illuminate\Validation\Rule;
use App\Models\Visitor;
use Session;

class Registration extends Component
{
    public $visitor = null;

    private $defaultCountry = "Indonesia";
    public $step = 1;
    public $tickets = [];
    public $countries = [];
    public $orders = null;
    public $selectedCountryInPhoneCode = null;
    public $phoneCode = '';

    public $visitorTicketIds = [];

    public $visitorQrCode;
    public $qrImageUrl;
    public $captcha;
    public $submitTicketError = null;

    // Loading state properties
    public $isProcessing = false;
    public $processingMessage = 'Processing your registration...';

    // Variable for step 2 (Ticket selection)
    public $totalPrice = 0;

    public $paymentMethods = ['Bank Transfer', 'Credit Card', 'E-Wallet'];

    public array $formData = [
        'name' => '',
        'email' => '',
        'email_retype' => '',
        'email_registered' => '',
        'country_code' => '',
        'phone_number' => '',
        // 'institution' => '',
        'entered_captcha' => '',
        'ticket_ids' => [],
        'payment_method' => '',
    ];

    // Variable for generating magic link & sending email
    protected $visitorMailerService;
    public $loginLink;

    public function __construct()
    {
        parent::__construct();
        $this->visitorMailerService = app(VisitorMailerService::class);
    }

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
        $tickets = VisitorProduct::where('valid_date', '>=', today())->get();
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

        if ($this->step == 2) {
            $this->loadTickets();

            if ($this->visitor != null) {
                $orders = VisitorOrder::with(['visitorOrderDetails.visitorProduct', 'visitorOrderDetails.visitorVisitorQr.visitorQr'])->where('visitor_id', '=', $this->visitor->id)->get();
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
    }

    public function previousStep(int $toStep = null)
    {
        $this->resetErrorBag();
        $this->resetValidation();

        $this->step--;

        if ($toStep != null && $toStep > 0) {
            $this->step = $toStep;
        }
        if ($this->step == 1) {
            $this->formData['entered_captcha'] = '';
            $this->formData['ticket_ids'] = [];
            $this->formData['email_retype'] = '';
            $this->visitorTicketIds = [];
            $this->orders = null;
            $this->visitor = null;
            $this->totalPrice = 0;
        }

        if ($this->step == 2) {
            $this->formData['entered_captcha'] = '';
            $this->formData['ticket_ids'] = [];
            $this->formData['email_retype'] = '';
            $this->visitorTicketIds = [];
            $this->totalPrice = 0;

            $this->loadTickets();
            if ($this->visitor != null) {
                $orders = VisitorOrder::with(['visitorOrderDetails.visitorProduct'])->where('visitor_id', '=', $this->visitor->id)->get();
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
                'formData.email' => 'required|email|max:100',
                'formData.country_code' => 'required',
                'formData.phone_number' => [
                    'required',
                    'numeric',
                    'digits_between:7,13',
                ],
                'formData.entered_captcha' => 'required',
            ];
        } elseif ($this->step == 2) {
            $rules = [
                'formData.ticket_ids' => 'required|array|min:1|max:3',
            ];
        } elseif ($this->step == 3) {
            $rules = [
                'formData.payment_method' => 'required',
            ];
        }

        $this->validate($rules);
    }

    public function submitFormRegister()
    {
        try {
            // Start loading
            $this->isProcessing = true;
            $this->processingMessage = 'Validating your information...';

            $rules = [
                'formData.email' => 'required|email',
                'formData.email_retype' => 'required|email|same:formData.email',
            ];

            $this->validate($rules);

            $resetCaptcha = function () {
                Session::forget('captcha_code');
                $this->generateCaptcha();
                $this->formData['entered_captcha'] = '';
                $this->formData['email_retype'] = '';
            };

            // Check if visitor already exists
            $visitor = Visitor::firstWhere([
                'email' => $this->formData['email'],
            ]);

            $this->validateStep();

            // Validate Captcha
            if ($this->formData['entered_captcha'] !== Session::get('captcha_code')) {
                $this->addError('captcha', 'Captcha is incorrect. Please try again.');
                $resetCaptcha();
                $this->isProcessing = false;
                return;
            }

            // If visitor already registered
            if ($visitor != null) {
                $this->visitor = $visitor;
                $this->processingMessage = 'Loading your registration data...';

                // Load visitor's orders
                $this->orders = VisitorOrder::with([
                    'visitorOrderDetails.visitorProduct',
                    'visitorOrderDetails.visitorVisitorQr.visitorQr'
                ])
                    ->where('visitor_id', $visitor->id)
                    ->get();

                if ($this->orders->count() > 0) {
                    $firstOrder = $this->orders->first();

                    // Generate login link - single token format
                    try {
                        $this->loginLink = $this->visitorMailerService->generateLoginLink($visitor->id, $firstOrder->id);

                        Log::info('Login link generated for existing visitor:');
                        Log::info('Visitor ID: ' . $visitor->id);
                        Log::info('Order ID: ' . $firstOrder->id);
                        Log::info('Generated Link: ' . $this->loginLink);

                        // Verify link format
                        if (strpos($this->loginLink, '/visitor/auto-login/') === false) {
                            Log::warning('Login link format mismatch! Expected: /visitor/auto-login/{token}');
                        }
                    } catch (\Exception $e) {
                        Log::error('Failed to generate login link for existing visitor: ' . $e->getMessage());
                        $this->addError('general_error', 'Unable to generate login link. Please contact support.');
                        $this->isProcessing = false;
                        return;
                    }

                    // Get QR code for display
                    foreach ($this->orders as $order) {
                        foreach ($order->visitorOrderDetails as $detail) {
                            if ($detail->visitorVisitorQr) {
                                $this->visitorQrCode = $detail->visitorVisitorQr->visitor_qr_id;
                                $this->qrImageUrl = route('email.qr', ['id' => $detail->visitorVisitorQr->id]);
                                break 2;
                            }
                        }
                    }
                }

                $resetCaptcha();

                // If visitor has orders, go to step 3
                if ($this->orders->count() > 0) {
                    $this->step = 3;
                    $this->isProcessing = false;
                    return;
                }
            }

            $resetCaptcha();

            // New visitor - process registration
            $this->processingMessage = 'Processing your registration...';
            $this->autoSelectAndProcessTicket();
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->isProcessing = false;
            Session::forget('captcha_code');
            $this->generateCaptcha();
            $this->formData['entered_captcha'] = '';
            throw $e;
        } catch (Exception $e) {
            $this->isProcessing = false;
            Log::error('Registration error in submitFormRegister: ' . $e->getMessage());
            $this->addError('general_error', 'Registration failed: ' . $e->getMessage());
        }
    }

    // Auto-select and process ticket
    public function autoSelectAndProcessTicket()
    {
        try {
            $this->processingMessage = 'Processing your ticket...';

            $ticket = VisitorProduct::where('valid_date', '>=', today())
                ->orderBy('id', 'asc')
                ->first();

            if (!$ticket) {
                $this->nextStep();
                $this->isProcessing = false;
                return;
            }

            $this->formData['ticket_ids'] = [$ticket->id];
            $this->calculateTotalPrice();

            // If visitor doesn't exist yet, create new
            if (!$this->visitor) {
                $this->processingMessage = 'Creating your account...';
                $visitor = Visitor::create([
                    'name' => $this->formData['name'],
                    'email' => $this->formData['email'],
                    'country_code' => $this->formData['country_code'],
                    'phone' => $this->formData['phone_number'],
                ]);
                $this->visitor = $visitor;
            }

            $this->processingMessage = 'Finalizing your registration...';
            $this->processAutoTicketOrder($this->visitor, $ticket);
        } catch (Exception $e) {
            $this->isProcessing = false;
            Log::error('Auto ticket selection failed: ' . $e->getMessage());
            $this->addError('general_error', 'Error processing ticket: ' . $e->getMessage());
        }
    }

    // Process auto-selected ticket order
    private function processAutoTicketOrder($visitor, $ticket)
    {
        try {
            $this->processingMessage = 'Creating your order...';

            DB::beginTransaction();

            // Generate registration number
            do {
                $regNo = random_int(10000000, 99999999);
            } while (VisitorOrder::where('registration_number', $regNo)->exists());

            // Create order
            $visitorOrder = VisitorOrder::create([
                'visitor_id' => $visitor->id,
                'registration_number' => $regNo,
                'visitor_order_status_id' => VisitorOrderStatus::VISITOR_ORDER_STATUS['unpaid'],
                'total_price' => $this->totalPrice,
            ]);

            // Create order detail
            $visitorOrderDetail = VisitorOrderDetail::create([
                'visitor_order_id' => $visitorOrder->id,
                'visitor_product_id' => $ticket->id,
            ]);

            // Assign QR code
            $availableQr = \App\Models\VisitorQr::whereNotIn('id', function ($query) {
                $query->select('visitor_qr_id')->from('visitor_visitor_qrs');
            })
                ->orderBy('index', 'asc')
                ->lockForUpdate()
                ->first();

            if (!$availableQr) {
                throw new Exception('No QR codes available');
            }

            $visitorVisitorQr = VisitorVisitorQr::create([
                'visitor_id' => $visitor->id,
                'visitor_order_id' => $visitorOrder->id,
                'visitor_order_detail_id' => $visitorOrderDetail->id,
                'visitor_qr_id' => $availableQr->id,
            ]);

            // Generate login link - single token format
            try {
                $this->loginLink = $this->visitorMailerService->generateLoginLink($visitor->id, $visitorOrder->id);

                Log::info('Login link generated in processAutoTicketOrder:');
                Log::info('Visitor ID: ' . $visitor->id);
                Log::info('Order ID: ' . $visitorOrder->id);
                Log::info('Generated Link: ' . $this->loginLink);

                // Validate link format
                if (strpos($this->loginLink, '/visitor/auto-login/') === false) {
                    Log::error('Login link format incorrect! Expected: /visitor/auto-login/{token}');
                    Log::error('Actual link: ' . $this->loginLink);
                    throw new Exception('Login link format incorrect');
                }
            } catch (\Exception $e) {
                Log::error('Failed to generate login link in processAutoTicketOrder: ' . $e->getMessage());
                throw new Exception('Failed to generate login link: ' . $e->getMessage());
            }

            $this->visitorQrCode = $visitorVisitorQr->visitor_qr_id;
            $this->qrImageUrl = route('email.qr', ['id' => $visitorVisitorQr->id]);

            // Create visitor activities
            $activities = Activity::pluck('id');
            foreach ($activities as $activityId) {
                VisitorActivity::create([
                    'visitor_id' => $visitor->id,
                    'activities_id' => $activityId,
                    'visitor_qr_id' => $visitorVisitorQr->id,
                ]);
            }

            // Send email with QR - pass the login link
            dispatch(new SendVisitorQrJob(
                $visitorVisitorQr->load(['visitor', 'visitorOrderDetail.visitorProduct', 'visitorQr', 'visitorOrder']),
                $this->loginLink,  // Pass the login link
                $this->qrImageUrl
            ));

            DB::commit();

            // Load the orders for display
            $this->orders = VisitorOrder::with([
                'visitorOrderDetails.visitorProduct',
                'visitorOrderDetails.visitorVisitorQr.visitorQr'
            ])
                ->where('visitor_id', $visitor->id)
                ->get();

            $this->visitor = $visitor;

            // Go to success step
            $this->step = 3;
            $this->isProcessing = false;

            Log::info('Registration completed successfully for visitor ' . $visitor->id);
        } catch (Exception $e) {
            DB::rollBack();
            $this->isProcessing = false;
            Log::error('Auto ticket processing failed: ' . $e->getMessage());
            $this->addError('general_error', 'Registration failed. Please try again.');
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
        $this->isProcessing = true;
        $this->processingMessage = 'Processing your ticket order...';

        $this->validateStep();
        $visitor = $this->visitor;

        try {
            $productIds = [];
            $productNames = [];
            DB::beginTransaction();

            if ($visitor == null) {
                $this->processingMessage = 'Creating your account...';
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

            // Generate login link - single token format
            try {
                $this->loginLink = $this->visitorMailerService->generateLoginLink($visitor->id, $visitorOrder->id);

                Log::info('Login link generated in submitFormTicket:');
                Log::info('Visitor ID: ' . $visitor->id);
                Log::info('Order ID: ' . $visitorOrder->id);
                Log::info('Generated Link: ' . $this->loginLink);

                // Validate link format
                if (strpos($this->loginLink, '/visitor/auto-login/') === false) {
                    Log::error('Login link format incorrect in submitFormTicket!');
                    Log::error('Actual link: ' . $this->loginLink);
                }
            } catch (\Exception $e) {
                Log::error('Failed to generate login link in submitFormTicket: ' . $e->getMessage());
                throw new Exception('Failed to generate login link');
            }

            foreach ($this->formData['ticket_ids'] as $ticketId) {
                $visitorOrderDetail = VisitorOrderDetail::create([
                    'visitor_order_id' => $visitorOrder->id,
                    'visitor_product_id' => $ticketId,
                ]);
                array_push($productIds, $visitorOrderDetail->visitor_product_id);
                array_push($productNames, array_search($visitorOrderDetail->visitor_product_id, \App\Models\VisitorProduct::VISITOR_PRODUCT));
            }

            $ticketCount = count($visitorOrder->visitorOrderDetails);

            $availableQrs = \App\Models\VisitorQr::whereNotIn('id', function ($query) {
                $query->select('visitor_qr_id')->from('visitor_visitor_qrs');
            })
                ->orderBy('index', 'asc')
                ->lockForUpdate()
                ->limit($ticketCount)
                ->get();

            $activities = Activity::pluck('id');
            $firstVisitorQrId = null;

            foreach ($visitorOrder->visitorOrderDetails as $index => $detail) {
                $visitorVisitorQr = VisitorVisitorQr::with(['visitor', 'visitorOrderDetail.visitorProduct', 'visitorQr', 'visitorOrder'])->create([
                    'visitor_id' => $visitorOrder->visitor->id,
                    'visitor_order_id' => $visitorOrder->id,
                    'visitor_order_detail_id' => $detail->id,
                    'visitor_qr_id' => $availableQrs[$index]->id,
                ]);

                if ($index === 0) {
                    $this->visitorQrCode = $visitorVisitorQr->visitor_qr_id;
                    $firstVisitorQrId = $visitorVisitorQr->id;
                    $this->qrImageUrl = route('email.qr', ['id' => $visitorVisitorQr->id]);
                }

                // Send email with login link
                dispatch(new SendVisitorQrJob(
                    $visitorVisitorQr,
                    $this->loginLink,  // Pass the login link
                    $this->qrImageUrl
                ));

                foreach ($activities as $activityId) {
                    VisitorActivity::create([
                        'visitor_id' => $visitor->id,
                        'activities_id' => $activityId,
                        'visitor_qr_id' => $visitorVisitorQr->id,
                    ]);
                }
            }

            DB::commit();

            $this->visitor = $visitor;
            $this->nextStep();
            $this->isProcessing = false;
        } catch (Exception $e) {
            $this->isProcessing = false;
            $this->addError('checkout_error', 'Checkout Failed. Please try again later.');
            Log::error('Ticket submission error: ' . $e->getMessage());
            $this->submitTicketError = $e->getMessage();

            if (count($this->tickets) == 1) {
                $this->step = 1;
            }

            DB::rollBack();
        }
    }

    // Function for step 3 (Payment)
    public function createNewOrder()
    {
        if (count($this->tickets) > 1) {
            $this->previousStep();
        } else {
            $this->previousStep(1);
        }
    }

    public function render()
    {
        return view('visitor.livewire.registration');
    }

    // Add this method to your Registration Livewire component class
    public function showQrImage($id)
    {
        try {
            // Find the visitor QR record
            $visitorVisitorQr = VisitorVisitorQr::with('visitorQr')->findOrFail($id);

            // Get the QR code filename
            $filename = $visitorVisitorQr->visitorQr->index . '.png';
            $path = storage_path('app/private/event/qrcodes/' . $filename);

            // Check if file exists
            if (!file_exists($path)) {
                abort(404, 'QR code not found');
            }

            // Return the image with proper headers
            return response()->file($path, [
                'Content-Type' => 'image/png',
                'Cache-Control' => 'public, max-age=31536000',
                'Content-Disposition' => 'inline; filename="qr-code.png"',
            ]);
        } catch (\Exception $e) {
            \Log::error('QR code access error: ' . $e->getMessage());
            abort(404, 'QR code not found');
        }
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

            'formData.institution.required' => 'Institution is required.',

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
