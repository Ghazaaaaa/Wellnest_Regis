<?php

namespace App\Http\Controllers\Exhibitor;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExhibitorProfileRequest;
use App\Models\Customer;
use Auth;
use Illuminate\Http\Request;
use Log;
use Response;
use Storage;

class ExhibitorController extends Controller
{
    public function index($page = "profile")
    {
        return view('exhibitor.dashboard');
    }

    public function updateProfile(ExhibitorProfileRequest $request)
    {
        $user = Auth::user();
        $customer = Customer::firstWhere('user_id', $user->id);
        $customer->update([
            'country_phone_code_id' => $request->country_phone_code_id,
            'phone' => $request->phone,
            'company_name' => $request->company_name,
            'business_sector_id' => $request->company_business_sector,
            'company_website' => $request->company_website,
            'company_address' => $request->company_address,
            'country_id' => $request->country_id,
            'state_id' => $request->state_id,
            'city_id' => $request->city_id,
            'company_social_media' => $request->company_social_media,
        ]);

        // Handle file upload (jika ada)
        if ($request->hasFile('business_card')) {
            // Hapus file lama jika ada
            if ($customer->business_card) {
                Storage::disk('private')->delete($customer->business_card);
            }
            // Ambil nama asli file
            $filename = $request->file('business_card')->getClientOriginalName();
            // Simpan file di folder 'private/exhibitor/business_cards' dengan nama asli
            $path = $request->file('business_card')->storeAs('exhibitor/business_cards', $filename, 'private');

            // Simpan path ke database
            $customer->business_card = $filename;
        }
        if ($request->hasFile('product_catalog')) {
            // Hapus file lama jika ada
            if ($customer->product_catalog) {
                Storage::disk('private')->delete($customer->product_catalog);
            }

            // Ambil nama asli file
            $filename = time() . '_' . $request->file('product_catalog')->getClientOriginalName();

            // Simpan file dengan nama asli ke storage private
            $path = $request->file('product_catalog')->storeAs('exhibitor/product_catalogs', name :$filename, options: 'private');

            // Simpan path ke database
            $customer->product_catalog = $filename;
        }

        $customer->save(); // Simpan perubahan

        return response()->json([
            'status' => 'success',
            'message' => 'Company Profile updated successfully!',
        ]);
    }


    public function getFile(Request $request)
    {
        $filename = $request->query('filename');
        $folder = $request->query('folder'); // Bisa 'business_cards' atau 'product_catalogs'
    
        if (!$filename || !$folder) {
            abort(404, 'File not found.');
        }
    
        $path = "exhibitor/$folder/$filename";
    
        if (!Storage::disk('private')->exists($path)) {
            abort(404, 'File not found.');
        }
    
        return response()->file(Storage::disk('private')->path($path));
    }
}
