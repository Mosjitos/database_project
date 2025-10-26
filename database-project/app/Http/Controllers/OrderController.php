<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Redirect to profile page with orders tab
    public function index()
    {
        return redirect()->route('profile.edit', ['tab' => 'orders']);
    }
}
