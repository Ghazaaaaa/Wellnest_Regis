<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\CaptchaController;
use App\Http\Controllers\Controller;
use App\Models\Visitor;
use App\Models\VisitorOrder;
use App\Models\VisitorOrderStatus;
use App\Models\VisitorProduct;
use App\Models\VisitorQr;
use App\Models\VisitorVisitorQr;
use DB;
use Exception;
use Illuminate\Http\Request;
use Log;
use Response;
use Storage;

class RegistrationController extends Controller
{

    public $apiKey = 'e4b0f9a23c7d9a6b18f7e3d4c1a7b02f';
    /**
     * Display a listing of the resource.
     *
     */
    public function index()
    {

        return view('visitor.index');
    }
    public function indexOts()
    {

        return view('visitor.index-ots');
    }

    public function handlePayment(Request $request)
    {
        $payload = $request->all();
        $apiKey = $request->header('x-api-key');

        if ($apiKey !== $this->apiKey) {
            return response()->json(['message' => 'Unauthorized: Invalid API Key'], 401);
        }

        if (!isset($payload['status']) || $payload['status'] !== 'paid') {
            return response()->json(['message' => 'Invalid `status`'], 400);
        }

        $regNo = $payload['reg_no'] ?? null;
        if (!$regNo) {
            return response()->json(['message' => '`reg_no` is required'], 400);
        }

        $visitorOrder = VisitorOrder::with(['visitor', 'visitorOrderDetails'])
            ->where('registration_number', $regNo)
            ->first();

        if (!$visitorOrder) {
            return response()->json(['message' => 'Order with `reg_no` not found'], 404);
        }

        if ($visitorOrder->visitor_order_status_id === VisitorOrderStatus::VISITOR_ORDER_STATUS['paid']) {
            return response()->json([
                'message' => 'Order with `reg_no` already marked as paid',
            ], 409);
        }

        try {
            DB::beginTransaction();

            $visitorOrder->visitor_order_status_id = VisitorOrderStatus::VISITOR_ORDER_STATUS['paid'];
            $visitorOrder->save();

            $existingQr = VisitorVisitorQr::where('visitor_id', $visitorOrder->visitor->id)->first();

            $qrIdToAssign = $existingQr->visitor_qr_id ?? VisitorQr::whereNotIn('id', function ($query) {
                $query->select('visitor_qr_id')->from('visitor_visitor_qrs');
            })
                ->orderBy('index', 'asc')
                ->lockForUpdate()
                ->first()?->id;

            if (!$qrIdToAssign) {
                throw new Exception('No available QR code to assign.');
            }

            foreach ($visitorOrder->visitorOrderDetails as $detail) {
                VisitorVisitorQr::create([
                    'visitor_id' => $visitorOrder->visitor->id,
                    'visitor_order_id' => $visitorOrder->id,
                    'visitor_order_detail_id' => $detail->id,
                    'visitor_qr_id' => $qrIdToAssign,
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Order with `reg_no` ' . $regNo . ' successfully marked as paid',
            ]);

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Internal Server Error',
            ], 500);
        }
    }


    public function getVisitorQr(Request $request, $registrationNumber, $visitorOrderDetailId)
    {
        // Validasi input dasar
        if (!is_string($registrationNumber) || !is_numeric($visitorOrderDetailId)) {
            abort(400, 'Invalid input.');
        }
    
        // Ambil VisitorOrder berdasarkan registration number
        $visitorOrder = VisitorOrder::where('registration_number', $registrationNumber)->first();
        if (!$visitorOrder) {
            abort(404, 'Visitor order not found.');
        }
    
        // Ambil VisitorVisitorQr dengan eager load visitorQr
        $visitorVisitorQr = VisitorVisitorQr::with(['visitorQr','visitorOrderDetail.visitorProduct'])
            ->where('visitor_order_id', $visitorOrder->id)
            ->where('visitor_order_detail_id', $visitorOrderDetailId)
            ->first();
    
        if (!$visitorVisitorQr || !$visitorVisitorQr->visitorQr) {
            abort(404, 'QR not found for given visitor order detail.');
        }
    
        // Dapatkan nama file dan path file
        $filename = $visitorVisitorQr->visitorQr->index . '.png';
        $path = "visitor/qrcode/filename_by_index/{$filename}";
    
        // Cek keberadaan file QR code
        if (!Storage::disk('private')->exists($path)) {
            abort(404, 'QR code file not found.');
        }
    
        $fullPath = Storage::disk('private')->path($path);
    
        // Jika permintaan untuk download file
        if ($request->has('download')) {
            // Buat nama file download yang aman
            $safeProduct = preg_replace('/[^A-Za-z0-9_\-]/', '_', $visitorVisitorQr->visitorOrderDetail->visitorProduct->name ?? 'Product');
            $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $visitorOrder->visitor->name ?? 'Visitor');
            $visitorQrNumber = $visitorVisitorQr->visitorQr->index;
            $downloadName = 'QR_' . $safeProduct . '_' . $safeName . '_' . $registrationNumber . '_'. $visitorQrNumber. '.png';
    
            return response()->download($fullPath, $downloadName, [
                'Content-Type' => 'image/png'
            ]);
        }
    
        // Jika bukan untuk download, tampilkan file langsung
        return response()->file($fullPath, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'inline; filename="' . $filename . '"'
        ]);
    }
    




    /**
     * Show the form for creating a new resource.
     *
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        return redirect()->route('visitor-registration.success');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function showQr($number, $token)
    {

    }
}
