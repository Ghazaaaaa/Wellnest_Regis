<?php

namespace App\Repositories;

use App\Models\Booth;
use App\Models\Cart;
use App\Models\OrderDetail;
use App\Models\Subproduct;
use Illuminate\Support\Facades\Auth;

class BoothRepository extends BaseRepository
{
    /**
     * @var array
     */
    protected $fieldSearchable = [
        'name',
        'description',
        'price',
        'stock',
        'category_id'
    ];

    /**
     * Return searchable fields.
     *
     * @return array
     */
    public function getFieldsSearchable()
    {
        return $this->fieldSearchable;
    }

    /**
     * Configure the Model.
     **/
    public function model()
    {
        return Booth::class;
    }
    public function addBoothToCart($boothName)
    {
        // TODO:: Check if booth already checkout by other person

        $booth = Booth::where('name', $boothName)->first();
        if (!$booth) {
            return response()->json([
                'success' => false,
                'status' => 404,
                'message' => 'Booth not found',
            ], 404);
        }

        $boothInOtherOrder = OrderDetail::whereHas('booth', function ($query) use ($boothName) {
            $query->where('name', $boothName);
        })->with('booth')->first();


        if ($boothInOtherOrder != null) {
            return response()->json([
                'success' => false,
                'status' => 404,
                'message' => 'Booth now is unavailable!, select new booth',
            ], 404);
        }


        $user = Auth::user();

        // Gunakan firstOrCreate agar cart tidak dibuat dua kali
        $cart = Cart::firstOrCreate(['user_id' => $user->id]);

        // Cek apakah booth sudah ada dalam cart
        if ($cart->booths()->where('product_id', $booth->id)->exists()) {
            return response()->json([
                'success' => false,
                'status' => 400,
                'message' => 'Booth already in cart',
            ], 400);
        }

        // Tambahkan booth ke cart (pastikan tabel pivot benar)
        $cart->booths()->attach($booth->id);

        return response()->json([
            'success' => true,
            'status' => 200,
            'message' => 'Booth added to cart',
            'data' => ['booth' => $booth],
        ]);
    }


    public function getBoothesInCart()
    {
        $cart = Cart::with(['booths'])->firstWhere('user_id', Auth::user()->id);
        if (!$cart) {
            return [];
        }

        $booths = $cart->booths;

        // Ambil semua subproduct_id dari pivot
        $subproductIds = $booths->pluck('pivot.subproduct_id')->filter()->unique()->toArray();

        // Ambil semua subproducts sekaligus dengan detailnya
        $subproducts = Subproduct::with('subproductDetails')
            ->whereIn('id', $subproductIds)
            ->get()
            ->keyBy('id');

        // Assign subproduct ke masing-masing booth
        foreach ($booths as $booth) {
            $subproductId = $booth->pivot->subproduct_id;
            $booth->subproduct = $subproducts[$subproductId] ?? null;
        }

        return $booths;
    }




}