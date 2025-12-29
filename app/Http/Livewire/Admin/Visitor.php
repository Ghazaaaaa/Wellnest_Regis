<?php

namespace App\Http\Livewire\Admin;

use App\Jobs\SendVisitorQrJob;
use App\Models\VisitorProduct;
use App\Models\VisitorVisitorQr;
use Artisan;
use Livewire\Component;
use Log;

class Visitor extends Component
{
    public $visitors = [];

    public $successMessage = null;

    // Filters
    public $filterName = '';
    // values: 'all' | 'sent' | 'not_sent'
    public $filterEmailSent = 'all';

    public $totalMailNotSend = 0;

    public $totalMailSend = 0;

    public $emailSendProcess = [];

    public function mount()
    {
        $this->setVisitorData();
    }

    public function setVisitorData()
    {
        $query = \App\Models\Visitor::with(['visitorVisitorQrs.visitorOrderDetail']);

        if (!empty($this->filterName)) {
            $query->where('name', 'like', '%' . $this->filterName . '%');
        }

        if ($this->filterEmailSent === 'sent') {
            $query->whereHas('visitorVisitorQrs', function ($q) {
                $q->whereNotNull('email_sent_at');
            });
        } elseif ($this->filterEmailSent === 'not_sent') {
            $query->whereHas('visitorVisitorQrs', function ($q) {
                $q->whereNull('email_sent_at');
            });
        }

        $visitors = $query->get();

        $visitors->each(function ($visitor) {
            $visitor->setRelation('visitorVisitorQrs', $visitor->visitorVisitorQrs->sortBy(function ($qr) {
                return optional($qr->visitorOrderDetail)->visitor_product_id;
            })->values());
        });

        $this->visitors = $visitors;

    }

    public function setTotalMailNotSend()
    {
        $this->totalMailNotSend = VisitorVisitorQr::whereNull('email_sent_at')->count();
    }

    public function setTotalMailSend()
    {
        $this->totalMailSend = VisitorVisitorQr::whereNotNull('email_sent_at')->count();
    }


    public function resendAllMail()
    {
        Artisan::call('queue:retry', ['id' => 'all']);
        $this->successMessage = 'Semua email gagal sedang diproses ulang.';
    }

    public function resendMail(VisitorVisitorQr $visitorVisitorQr)
    {
        $this->successMessage = "Email : '" . $visitorVisitorQr->visitor->name . "' Diproses";
        
        $visitorVisitorQr->is_email_sending = true;
        $visitorVisitorQr->save();

        dispatch(new SendVisitorQrJob($visitorVisitorQr));

    }

    public function dismissSuccessMessage()
    {
        $this->successMessage = null;
    }

    public function clearFilters()
    {
        $this->filterName = '';
        $this->filterEmailSent = 'all';
    }
    public function render()
    {
        $this->setVisitorData();
        $this->setTotalMailNotSend();
        $this->setTotalMailSend();
        return view('admin.visitor.livewire.visitor');
    }
}
