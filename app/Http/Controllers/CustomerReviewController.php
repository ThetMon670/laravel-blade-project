<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Models\Review;
use App\Models\HotelReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreHotelReviewRequest;

class CustomerReviewController extends Controller
{
    public function create()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to continue.');
        }
        if (Auth::user()->role !== 'customer') {
            abort(403, 'Only customers can create reviews.');
        }
        $hotels = Hotel::all();
        return view('contact',compact('hotels'));
    }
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

        return redirect()->route('welcome')->with('success', 'Review submitted successfully!');
    }
}
