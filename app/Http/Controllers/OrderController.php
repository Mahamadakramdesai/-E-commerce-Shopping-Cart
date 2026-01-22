<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\OrderService;
class OrderController extends Controller
{
    public function placeOrder(OrderService $orderService)
    {
        $orderService->placeOrder(Auth::user());

        return back();
    }
}
