<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use App\Http\Requests\StoreHotelRequest;
use App\Http\Requests\UpdateHotelRequest;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
// use Illuminate\Validation\Rule;
// use Illuminate\Support\Facades\Hash;
// use Illuminate\Validation\Rules\Password;

class HotelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $hotels = Hotel::all();
        return view('admin.hotels.index',compact('hotels'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.hotels.create');
    }
    

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreHotelRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreHotelRequest $request)
    {
        $hotel = new Hotel();
        $hotel->name=$request->name;
        $hotel->location=$request->location;
        $hotel->check_in_time=$request->check_in_time;
        $hotel->check_out_time=$request->check_out_time;
        $hotel->description=$request->description;
        $hotel->rating=$request->rating;
        $hotel->save();
        return redirect()->route('admin.hotels.index')
        ->with('success','The hotel created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Hotel  $hotel
     * @return \Illuminate\Http\Response
     */
    public function show(Hotel $hotel)
    {
        //
    }
    public function find(Request $request)
    {
        $search = $request->search;
        $hotels = Hotel::where(function($query) use ($search){
            $query->where('name','like',"%$search%")
            ->orwhere('location','like',"%$search%")
            ->orwhere('description','like',"%$search%")
            ->orwhere('rating','like',"%$search%")
            ->orwhere('check_in_time','like',"%$search%")
            ->orwhere('check_out_time','like',"%$search%");
        })
        ->get();
        return redirect()->route('admin.hotels.index');
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Hotel  $hotel
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $hotels = Hotel::find($id);
        return view('admin.hotels.edit', compact('hotels'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateHotelRequest  $request
     * @param  \App\Models\Hotel  $hotel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $hotel = Hotel::findOrFail($id);
        $hotel->update([
            'name'=>$request['name'],
            'location'=>$request['location'],
            'check_in_time'=>$request['check_in_time'],
            'check_out_time'=>$request['check_out_time'],
            'description'=>$request['description'],
            'rating'=>$request['rating'],
        ]);
        return redirect()->route('admin.hotels.index')
        ->with('info','The hotel updated successfully');
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Hotel  $hotel
     * @return \Illuminate\Http\Response
     */
     public function destroy($hotelID)
    {
        $hotels=Hotel::find($hotelID);
        $hotels->delete();
        return redirect()->route('admin.hotels.index')
        ->with('error','The hotel deleted successfully');
    }
}
