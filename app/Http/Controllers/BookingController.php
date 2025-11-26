<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Models\Payment;
use App\Models\Room;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Booking::with('rooms', 'payments')->get();
    }

    /**
     * Checkout page - Show cart items and booking summary
     */
    public function checkout()
    {
        $cartItems = $this->cartService->getCart();
        
        if (empty($cartItems)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty!');
        }

        $totalAmount = $this->cartService->getTotalAmount();

        return view('cart.checkout', compact('cartItems', 'totalAmount'));
    }

    /**
     * Process booking from cart
     */
    public function processFromCart(Request $request)
    {
        $cartItems = $this->cartService->getCart();
        
        if (empty($cartItems)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty!');
        }

        try {
            DB::beginTransaction();

            // Calculate total amount from cart
            $totalAmount = $this->cartService->getTotalAmount();

            // Get the first cart item for dates (assuming all items have same dates)
            $firstItem = reset($cartItems);

            // 1️⃣ Create booking
            $booking = Booking::create([
                'customer_id'    => Auth::id(),
                'admin_id'       => 1, // Default admin ID or get from config
                'check_in_date'  => $firstItem['check_in_date'],
                'check_out_date' => $firstItem['check_out_date'],
                'status'         => 'pending',
            ]);

            // 2️⃣ Attach rooms from cart
            foreach ($cartItems as $item) {
                $booking->rooms()->attach($item['room_id'], [
                    'quantity' => $item['quantity'],
                ]);
            }

            // 3️⃣ Create payment
            $payment = Payment::create([
                'booking_id' => $booking->id,
                'name'       => $request->payment_method ?? 'Credit Card', // Default payment method
                'amount'     => $totalAmount,
                'status'     => 'pending',
            ]);

            // 4️⃣ Clear cart
            $this->cartService->clearCart();

            DB::commit();

            return redirect()->route('booking.confirmation', $booking->id)
                ->with('success', 'Booking completed successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('cart.checkout')
                ->with('error', 'Booking failed. Please try again.');
        }
    }

    /**
     * Store a newly created resource in storage - Your original API method
     *
     * @param  \App\Http\Requests\StoreBookingRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBookingRequest $request)
    {
        $request->validate([
            'customer_id'        => 'required|exists:customers,id',
            'admin_id'           => 'required|exists:admins,id',
            'check_in_date'      => 'required|date',
            'check_out_date'     => 'required|date|after:check_in_date',
            'rooms'              => 'required|array|min:1',
            'rooms.*.room_id'    => 'required|exists:rooms,id',
            'rooms.*.quantity'   => 'required|integer|min:1',
            'payment.name'       => 'required|string',
        ]);

        // 1️⃣ Create booking
        $booking = Booking::create([
            'customer_id'    => $request->customer_id,
            'admin_id'       => $request->admin_id,
            'check_in_date'  => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'status'         => 'pending',
        ]);

        // 2️⃣ Attach rooms and calculate total amount
        $totalAmount = 0;
        foreach ($request->rooms as $room) {
            $booking->rooms()->attach($room['room_id'], [
                'quantity' => $room['quantity'],
            ]);

            $roomModel = Room::find($room['room_id']);
            $totalAmount += $roomModel->price * $room['quantity'];
        }

        // 3️⃣ Create payment
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'name'       => $request->payment['name'],
            'amount'     => $totalAmount,
            'status'     => 'pending',
        ]);

        // 4️⃣ Return booking with rooms and payments
        return response()->json([
            'message' => 'Booking created successfully!',
            'data'    => $booking->load('rooms', 'payments'),
        ], 201);
    }

    /**
     * Booking confirmation page
     */
    public function confirmation(Booking $booking)
    {
        $booking->load('rooms', 'payments');
        return view('booking.confirmation', compact('booking'));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Booking  $booking
     * @return \Illuminate\Http\Response
     */
    public function show(Booking $booking)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Booking  $booking
     * @return \Illuminate\Http\Response
     */
    public function edit(Booking $booking)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateBookingRequest  $request
     * @param  \App\Models\Booking  $booking
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBookingRequest $request, Booking $booking)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Booking  $booking
     * @return \Illuminate\Http\Response
     */
    public function destroy(Booking $booking)
    {
        //
    }
}