<?php

namespace App\Services;

use App\Models\Room;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected $cartKey = 'booking_cart';

    public function addToCart(Room $room, $checkInDate, $checkOutDate, $quantity = 1)
    {
        $cart = Session::get($this->cartKey, []);

        $key = $room->id . '_' . $checkInDate . '_' . $checkOutDate;

        $nights = $this->calculateNights($checkInDate, $checkOutDate);

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $quantity;
            $cart[$key]['total_price'] = $room->price * $cart[$key]['quantity'] * $nights;
        } else {
            $cart[$key] = [
                'room_id' => $room->id,
                'room_number' => $room->room_number,
                'room_type' => $room->room_type,
                'price' => $room->price,
                'currency' => $room->currency,
                'quantity' => $quantity,
                'check_in_date' => $checkInDate,
                'check_out_date' => $checkOutDate,
                'total_price' => $room->price * $quantity * $nights,
                'nights' => $nights
            ];
        }

        Session::put($this->cartKey, $cart);
        return $cart;
    }

    public function removeFromCart($key)
    {
        $cart = Session::get($this->cartKey, []);
        
        if (isset($cart[$key])) {
            unset($cart[$key]);
            Session::put($this->cartKey, $cart);
        }

        return $cart;
    }

    public function updateQuantity($key, $quantity)
    {
        $cart = Session::get($this->cartKey, []);
        
        if (isset($cart[$key]) && $quantity > 0) {
            $cart[$key]['quantity'] = $quantity;
            $cart[$key]['total_price'] = $cart[$key]['price'] * $quantity * $cart[$key]['nights'];
            Session::put($this->cartKey, $cart);
        }

        return $cart;
    }

    public function getCart()
    {
        return Session::get($this->cartKey, []);
    }

    public function getCartCount()
    {
        $cart = $this->getCart();
        return array_sum(array_column($cart, 'quantity'));
    }

    public function getTotalAmount()
    {
        $cart = $this->getCart();
        return array_sum(array_column($cart, 'total_price'));
    }

    public function clearCart()
    {
        Session::forget($this->cartKey);
    }

    private function calculateNights($checkIn, $checkOut)
    {
        $start = \Carbon\Carbon::parse($checkIn);
        $end = \Carbon\Carbon::parse($checkOut);
        return $start->diffInDays($end);
    }
}