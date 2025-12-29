<?php

namespace App\Http\Controllers\Exhibitor;

use App\Http\Controllers\Controller;
use App\Jobs\SendCheckoutMailJob;
use App\Jobs\SendCheckoutMailToTeamJob;
use App\Models\Booth;
use App\Models\Cart;
use App\Models\CartProduct;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderDetailStatus;
use App\Models\OrderStatus;
use App\Models\ProductSubproduct;
use App\Models\Subproduct;
use App\Services\OrderMailerService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Str;

class BoothController extends Controller
{
    public function getBooths($flag = "all")
    {
        $query = Booth::with(['orderDetails', 'category', 'subproducts']);

        switch ($flag) {
            case "available":
                $query->whereDoesntHave('orderDetails', function ($query) {
                    $query->where('order_detail_status_id', '!=', OrderDetailStatus::ORDER_DETAIL_STATUS['canceled']);
                });
                break;

            case "unavailable":
                $query->whereHas('orderDetails', function ($query) {
                    $query->where('order_detail_status_id', '!=', OrderDetailStatus::ORDER_DETAIL_STATUS['canceled']);
                });
                break;
        }

        $booths = $query->get();

        if ($booths->isEmpty()) {
            return response()->json([
                'success' => true,
                'status' => 200,
                'message' => 'Booths not found',
            ]);
        }

        return response()->json([
            'success' => true,
            'status' => 200,
            'data' => [
                'booths' => $booths
            ],
        ]);
    }



    public function getCart()
    {
        try {
            $cart = Cart::with(['booths.category'])
                ->firstWhere('user_id', Auth::id());

            if (!$cart) {
                return response()->json([
                    'success' => true,
                    'status' => 200,
                    'data' => ['cart' => ['booths' => []], 'totalPrice' => $this->calculatePriceInCart()],
                ]);
            }

            // Ambil semua subproduct_id dari pivot
            $subproductIds = $cart->booths->pluck('pivot.subproduct_id')->unique();

            // Ambil data subproduct sekaligus, lalu index berdasarkan ID
            $subproducts = Subproduct::whereIn('id', $subproductIds)->get()->keyBy('id');

            // Tambahkan subproduct terpilih ke masing-masing booth
            $cart->booths->transform(function ($booth) use ($subproducts) {
                $subproductId = $booth->pivot->subproduct_id;
                $booth->selected_subproduct = $subproducts[$subproductId] ?? null;
                return $booth;
            });

            return response()->json([
                'success' => true,
                'status' => 200,
                'data' => ['cart' => ['booths' => $cart->booths], 'totalPrice' => $this->calculatePriceInCart()],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'status' => 500,
                'message' => 'Something went wrong',
                'error' => $e->getMessage(),
            ], 500);
        }
    }



    public function getBooth($id)
    {
        $booth = Booth::with([
            'category.categoryDesigns',
            'subproducts' => function ($query) {
                $query->orderBy('id', 'asc');
            },
            'subproducts.subproductDetails' => function ($query) {
                $query->orderBy('id', 'asc');
            }
        ])->where('name', $id)->first();



        if (!$booth) {
            return response()->json([
                'success' => false,
                'status' => 404,
                'message' => 'Booth not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'status' => 200,
            'data' => ['booth' => $booth],
        ]);
    }

    public static function calculatePriceInCart()
    {
        $cart = Cart::with('booths')->firstWhere('user_id', Auth::user()->id);

        if (!$cart) {
            return 0;
        }

        $subproductIds = $cart->booths->pluck('pivot.subproduct_id')->unique();

        $subproducts = Subproduct::whereIn('id', $subproductIds)->get()->keyBy('id');

        $totalPrice = $cart->booths->reduce(function ($total, $booth) use ($subproducts) {
            $subproductId = $booth->pivot->subproduct_id;
            $price = $subproducts[$subproductId]->price ?? 0;

            return $total + (is_numeric($price) ? $price : 0);
        }, 0);

        return is_numeric($totalPrice) ? $totalPrice : 0;
    }



    public function addBoothToCart($id, $subproductId = null)
    {
        // Ambil booth berdasarkan name (pastikan unique)
        $booth = Booth::with(['category.categoryDesigns', 'subproducts'])->where('name', $id)->first();

        if (!$booth) {
            return response()->json([
                'success' => false,
                'status' => 404,
                'message' => 'Booth not found',
            ], 404);
        }

        // Validasi subproductId jika dikirimkan
        if ($subproductId !== null) {
            $isValidSubproductQuery = ProductSubproduct::where('product_id', $booth->id)
                ->where('subproduct_id', $subproductId);


            $isValidSubproductExist = $isValidSubproductQuery->exists();

            if (!$isValidSubproductExist) {
                return response()->json([
                    'success' => false,
                    'status' => 400,
                    'message' => 'Subproduct is not valid for this booth',
                ], 400);
            }
        }

        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'status' => 401,
                'message' => 'Unauthorized',
            ], 401);
        }

        // Wrap dalam transaksi agar data tetap konsisten
        DB::beginTransaction();
        try {
            $cart = Cart::firstOrCreate(['user_id' => $user->id]);

            // Hindari duplikat booth dalam cart
            if ($cart->booths()->where('product_id', $booth->id)->exists()) {
                return response()->json([
                    'success' => false,
                    'status' => 400,
                    'message' => 'Booth already in cart',
                ], 400);
            }

            // Attach booth ke cart (pivot table)
            $cart->booths()->attach($booth->id);

            // Update subproduct di pivot table jika ada
            if ($subproductId) {
                CartProduct::where([
                    'cart_id' => $cart->id,
                    'product_id' => $booth->id,
                ])->update(['subproduct_id' => $subproductId]);
            }

            $subproduct = Subproduct::with(['subproductDetails'])->find($subproductId);

            DB::commit();

            return response()->json([
                'success' => true,
                'status' => 200,
                'message' => 'Booth added to cart',
                'data' => ['booth' => $booth, 'subproduct' => $subproduct, 'totalPrice' => $this->calculatePriceInCart()],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'status' => 500,
                'message' => 'Something went wrong',
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    public function deleteBoothInCart($booth_id)
    {
        $cart = Cart::where('user_id', Auth::id())->first();
        $removedBooth = Booth::find($booth_id);
        if (!$cart) {
            return response()->json([
                'success' => false,
                'message' => 'Cart not found',
            ], 404);
        }

        // Hapus booth dari tabel pivot
        $cart->booths()->detach($booth_id);

        return response()->json([
            'success' => true,
            'message' => 'Booth removed from cart',
            'data' => ['removedBooth' => $removedBooth, 'booths' => $cart->booths, 'totalPrice' => $this->calculatePriceInCart()]
        ]);
    }

    public function checkoutProcess(Request $request, OrderMailerService $mailer)
    {
        $boothDescriptions = $request->input('boothDescriptions', []);

        $user = Auth::user();

        $customer = Customer::firstWhere('user_id', $user->id);

        if ($customer->phone == null) {
            return response()->json([
                'success' => false,
                'reason' => 'phone_number_not_found',
                'message' => 'Phone number is required for checkout process',
            ], 400);
        }

        $cart = Cart::with('booths')->where('user_id', $user->id)->first();

        if (!$cart || $cart->booths->isEmpty()) {
            return response()->json([
                'success' => false,
                'reason' => 'empty',
                'message' => 'Cart is empty or not found',
            ], 404);
        }

        // **Gunakan transaksi database untuk keamanan**
        DB::beginTransaction();
        try {
            // Cek jika order sudah checkout oleh orang lain
            $boothIds = $cart->booths->pluck('id');

            // Lock booth rows
            $lockedBooths = Booth::whereIn('id', $boothIds)
                ->lockForUpdate() // ⛔ LOCK here
                ->get();

            // Cek jika order sudah checkout oleh orang lain
            $boothInOtherOrders = OrderDetail::whereHas('booth', function ($query) use ($cart) {
                $query->whereIn('product_id', $cart->booths->pluck('id'));
            })
                ->where('order_detail_status_id', '!=', OrderDetailStatus::ORDER_DETAIL_STATUS['canceled']) // Menambahkan kondisi order_detail_status_id = 1
                ->with('booth')
                ->get();

            if ($boothInOtherOrders->isNotEmpty()) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'reason' => 'booked',
                    'message' => 'Booth now is unavailable!, select new booth',
                    'data' => ['booths' => $boothInOtherOrders],
                ], 409); // Use 409 Conflict
            }
            // Buat order baru
            $order = Order::with(['orderDetails'])->create([
                'order_number' => 'ORD-'
                    . str_replace(' ', '', strtoupper($customer->name))
                    . '-' . now()->format('YmdHis')
                    . '-' . Str::upper(Str::random(4)),
                'customer_id' => $customer->id,
                'order_status_id' => OrderStatus::ORDER_STATUS['unpaid'],
                'created_by' => $user->id,
                'updated_by' => $user->id,
            ]);
            $orderDetails = [];

            // Buat detail order
            foreach ($cart->booths as $booth) {
                $subproduct = Subproduct::find($booth->pivot->subproduct_id);
                $matched = collect($boothDescriptions)->firstWhere('booth_id', (string) $booth->id);
                $orderDetails[] = [
                    'order_id' => $order->id,
                    'product_id' => $booth->id,
                    'subproduct_id' => $booth->pivot->subproduct_id,
                    'product_name' => $booth->name,
                    'product_price' => $subproduct->price,
                    'notes' => $matched['description'] ?? '-',
                    'order_detail_status_id' => OrderDetailStatus::ORDER_DETAIL_STATUS['unpaid'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

            }

            // Masukkan ke database dalam sekali insert (lebih efisien)
            OrderDetail::insert($orderDetails);

            // Update total price order
            $order->update(['total_price' => $this->calculatePriceInCart()]);

            // Hapus cart setelah checkout
            $cart->booths()->detach();
            $cart->delete();


            // TODO : Send email to exhibitor and team
            try {
                dispatch(new SendCheckoutMailJob($user,$order))->onQueue('default');

                if(!$user->hasRole(['admin'])){
                    dispatch(new SendCheckoutMailToTeamJob($user,$order))->onQueue('default');

                }            
            } catch (\Exception $e) {
                throw new \RuntimeException($e->getMessage(), 500, $e);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Checkout process completed',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Checkout failed, please try again',
            ], 500);
        }
    }


}
