<?php

namespace App\Services;

use App;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class VisitorService
{
    protected string $apiUrl;

    public function __construct()
    {
        $this->apiUrl = "http://192.236.199.136/cnn/visitor.php";
    }

    public function sendVisitorData(array $data): mixed
    {
        // ----- Data Structure
        // $data = [
        //     'reg_no' => "111111",
        //     'product_id' => '1234',
        //     'product_name' => 'tiket2',
        //     'product_price' => 10000,
        //     'cust_wa' => '081390404971',
        //     'cust_name' => 'alfi',
        //     'cust_email' => 'alfi@gmail.com',
        // ];
        // ---- End Of Data Structure
        try {
            if (App::environment('production')) {
                $response = Http::withOptions(
                    [
                        'proxy' => "http://172.17.3.44:8080"
                    ]
                )->withHeaders([
                            'Content-Type' => 'application/json',
                        ])->post($this->apiUrl, $data);
            } else {
                $response = Http::withHeaders([
                    'Content-Type' => 'application/json',
                ])->post($this->apiUrl, $data);
            }

            if ($response->successful()) {
                $result = $response->json();

                if ($result === null) {
                    throw new \Exception("You have already completed the checkout process");
                }

                return $result;
            } else {
                throw new \Exception("API error: " . $response->status() . ' - ' . $response->body());
            }
        } catch (\Exception $e) {
            throw new \Exception("Failed to send visitor data: " . $e->getMessage(), $e->getCode(), $e);
        }
    }
}
