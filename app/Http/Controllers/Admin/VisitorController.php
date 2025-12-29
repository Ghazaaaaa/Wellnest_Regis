<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booth;
use App\Models\OrderDetail;
use App\Models\OrderDetailStatus;
use Auth;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function index()
    {
        return view('admin.visitor.index');
    }
}
