<?php

namespace App\Http\Livewire\Admin;

use App\Jobs\SendVisitorQrJob;
use App\Models\VisitorProduct;
use App\Models\VisitorVisitorQr;
use Artisan;
use Livewire\Component;
use Livewire\WithPagination;
use Log;

class Visitor extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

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
        // Data will be fetched in render() method now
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
        $this->resetPage(); // Reset to first page when clearing filters
    }

    public function updatingFilterName()
    {
        $this->resetPage(); // Reset to first page when filtering
    }

    public function updatingFilterEmailSent()
    {
        $this->resetPage(); // Reset to first page when filtering
    }

    public function render()
    {
        $this->setTotalMailNotSend();
        $this->setTotalMailSend();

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

        $visitors = $query->paginate(10);

        $visitors->getCollection()->transform(function ($visitor) {
            $visitor->setRelation('visitorVisitorQrs', $visitor->visitorVisitorQrs->sortBy(function ($qr) {
                return optional($qr->visitorOrderDetail)->visitor_product_id;
            })->values());
            return $visitor;
        });

        return view('admin.visitor.livewire.visitor', [
            'visitors' => $visitors,
        ]);
    }
}
