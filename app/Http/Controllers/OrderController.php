<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // List all orders for the admin
    public function index()
    {
        $orders = Order::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    // View specific order details
    public function show(Order $order)
    {
        // Load the items along with the order
        $order->load('items');
        return view('admin.orders.show', compact('order'));
    }
}
