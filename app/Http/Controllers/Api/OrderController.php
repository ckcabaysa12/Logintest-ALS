<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // 1. List orders (Admin/Owner can see all, Customer sees only theirs)
    public function index(Request $request)
    {
        // Added 'owner' to the check so they can see orders too
        if ($request->user()->role === 'admin' || $request->user()->role === 'owner') {
            return response()->json(Order::with('user')->orderBy('created_at', 'desc')->get());
        }

        return response()->json($request->user()->orders()->orderBy('created_at', 'desc')->get());
    }

    // 2. Store a new order (Called by the 'Order Now' button)
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_name' => 'required|string',
            'price' => 'required|string',
        ]);

        $order = Order::create([
            'user_id' => $request->user()->id,
            'product_name' => $data['product_name'],
            'price' => $data['price'],
        ]);

        return response()->json([
            'message' => 'Order placed successfully!',
            'order' => $order
        ], 201);
    }

    // 3. NEW: The Destroy function (This fixes your Cancel button error)
    public function destroy($id)
    {
        try {
            $order = Order::find($id);

            if (!$order) {
                return response()->json(['message' => 'Order not found'], 404);
            }

            $order->delete();

            return response()->json([
                'message' => 'Order canceled successfully!'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Server Error: ' . $e->getMessage()
            ], 500);
        }
    }
}