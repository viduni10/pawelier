<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        // In a full implementation, you would create the Order model and save it here.
        // Returning a mock JSON response for now.
        return response()->json([
            'success' => true,
            'message' => 'Order created successfully',
            'data' => $validated
        ], 201);
    }
}
