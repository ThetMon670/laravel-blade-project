<?php

namespace App\Http\Controllers;

use App\Models\HotelReview;
use App\Models\Hotel;
use App\Http\Requests\StoreHotelReviewRequest;
use App\Http\Requests\UpdateHotelReviewRequest;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HotelReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            $reviews = HotelReview::with(['customer', 'hotel'])->latest()->get();
        } else {
            $reviews = HotelReview::where('customer_id', Auth::id())
                ->with('hotel')
                ->latest()
                ->get();
        }

        return view('admin.reviews.index', compact('reviews'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (Auth::user()->role !== 'customer') {
            abort(403, 'Only customers can create reviews.');
        }

        $hotels = Hotel::all();
        return view('hotel-reviews.create', compact('hotels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreHotelReviewRequest $request)
    {
        if (Auth::user()->role !== 'customer') {
            return redirect()->route('login');
        }

        // Check for existing review
        $existingReview = HotelReview::where('customer_id', Auth::id())
            ->where('hotel_id', $request->hotel_id)
            ->first();

        if ($existingReview) {
            return back()->withErrors(['hotel_id' => 'You have already reviewed this hotel.']);
        }

        HotelReview::create([
            'customer_id' => Auth::id(),
            'hotel_id' => $request->hotel_id,
            'title' => $request->title,
            'content' => $request->content,
            'rating' => $request->rating,
        ]);

        return redirect()->route('hotel-reviews.index')
            ->with('success', 'Review created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(HotelReview $hotelReview)
    {
        if (Auth::user()->role !== 'admin' && $hotelReview->customer_id !== Auth::id()) {
            abort(403);
        }

        $hotelReview->load(['customer', 'hotel']);
        return view('hotel-reviews.show', compact('hotelReview'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HotelReview $review)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Only administrators can edit reviews.');
        }

        $hotels = Hotel::all();
        $customers = Customer::with('user')->get();
        return view('admin.reviews.edit', compact('review', 'hotels', 'customers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateHotelReviewRequest $request, HotelReview $review)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $review->update([
            'title' => $request->title,
            'content' => $request->content,
            'rating' => $request->rating,
        ]);

        return redirect()->route('admin.reviews.index')
            ->with('success', 'Review updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HotelReview $hotelReview)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $hotelReview->delete();

        return redirect()->route('hotel-reviews.index')
            ->with('success', 'Review deleted successfully.');
    }

    /**
     * Get reviews for a specific hotel (optional)
     */
    public function hotelReviews(Hotel $hotel)
    {
        $reviews = HotelReview::where('hotel_id', $hotel->id)
            ->with('customer')
            ->latest()
            ->get();

        return view('admin.reviews.index', compact('reviews', 'hotel'));
    }
}