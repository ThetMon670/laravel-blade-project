<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Http\Requests\StoreReviewRequest;
use App\Http\Requests\UpdateReviewRequest;
use App\Models\Hotel;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReviewController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $reviews = Review::all();
        return view('admin.reviews.index',compact('reviews'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.reviews.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreReviewRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreReviewRequest $request)
    {
        $hotel = new Review();
        $hotel->hotel_id=$request->hotel_id;
        $hotel->customer_name=$request->customer_name;
        $hotel->customer_country=$request->customer_country;
        $hotel->review=$request->review;
        $hotel->rating=$request->rating;
        $hotel->save();
        return redirect()->route('admin.reviews.index')
        ->with('success','The review created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function show(Review $review)
    {
        //
    }
    public function find(Request $request)
    {
        $search = $request->search;
        $reviews = Review::where(function($query) use ($search){
            $query->where('hotel_id','like',"%$search%")
            ->orwhere('customer_name','like',"%$search%")
            ->orwhere('customer_country','like',"%$search%")
             ->orwhere('review','like',"%$search%")
              ->orwhere('rating','like',"%$search%");
        })
        ->get();
        return view('admin.reviews.index',compact('reviews'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function edit(Review $review)
    {
        return view('admin.reviews.edit', compact('review'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateReviewRequest  $request
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateReviewRequest $request, Review $review)
    {
        $review->update([
            'hotel_id'=>$request['hotel_id'],
            'customer_name'=>$request['customer_name'],
            'customer_country'=>$request['customer_country'],
            'review'=>$request['review'],
            'rating'=>$request['rating'],
        ]);
        return redirect()->route('admin.reviews.index')
        ->with('info','The review updated successfully');
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Review  $review
     * @return \Illuminate\Http\Response
     */
    public function destroy(Review $review)
    {
        $review->delete();
        return redirect()->route('admin.reviews.index')
        ->with('error','The review deleted successfully');
    }
}
