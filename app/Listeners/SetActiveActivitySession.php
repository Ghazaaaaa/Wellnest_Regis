<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Http\Request;

class SetActiveActivitySession
{
    // Gunakan Dependency Injection untuk mengambil Request saat ini
    public function __construct(protected Request $request) {}

    public function handle(Login $event): void
    {
        // Ambil activity_id dari form login yang dikirim user
        if ($this->request->has('activity_id')) {
            session(['active_activity_id' => $this->request->activity_id]);
        }
    }
}
