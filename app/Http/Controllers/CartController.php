<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Darryldecode\Cart\Facades\CartFacade as Cart;

class CartController extends Controller
{
    // Add room to cart
    public function addToCart($room_id)
    {
        $customer = auth()->user()->customer;

        if (!$customer) {
            return response()->json(['error' => 'Customer profile not found'], 403);
        }

        $cart = Cart::session($customer->id);

        $room = Room::findOrFail($room_id);

        $existing = $cart->get($room->id);

        if ($existing) {
            $cart->update($room->id, ['quantity' => $existing->quantity + 1]);
        } else {
            $cart->add([
                'id' => $room->id,
                'name' => $room->room_type . ' #' . $room->room_number,
                'price' => $room->price,
                'quantity' => 1,
                'attributes' => [
                    'size_m2' => $room->size_m2,
                    'view' => $room->view,
                    'currency' => $room->currency,
                ]
            ]);
        }

        return response()->json([
            'room' => $room,
            'count' => $cart->getContent()->count(),
            'cart' => $cart->getContent()
        ]);
    }

    // Display cart page
    public function index()
    {
        $customer = auth()->user()->customer;
        $cart = Cart::session($customer->id)->getContent();
        $total = Cart::session($customer->id)->getTotal();
        return view('customer.cart', compact('cart', 'total'));
    }
}
