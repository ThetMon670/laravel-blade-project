<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Http\Resources\RoomResource;
use App\Models\Amenity;
use Illuminate\Http\Request;
use App\Models\Hotel;
use App\Models\RoomType;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $rooms = Room::all();
        return view('admin.rooms.index',compact('rooms'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $amenities = Amenity::all();
        return view('admin.rooms.create',compact('amenities'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreRoomRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRoomRequest $request)
    {
        $room = new Room();
        $room->hotel_id=$request->hotel_id;
        $room->room_number=$request->room_number;
        $room->room_type=$request->room_type;
        $room->size_m2=$request->size_m2;
        $room->view=$request->view;
        $room->max_adult=$request->max_adult;
        $room->max_children=$request->max_children;
        $room->price=$request->price;
        $room->currency=$request->currency;
        $room->description=$request->description;
        $room->save();

        if($request->has('amenities'))
        {
            $room->amenities()->sync($request->amenities);
        }
        return redirect()->route('admin.rooms.index')
        ->with('success','The room created successfully');
        
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Room  $room
     * @return \Illuminate\Http\Response
     */
    public function show(Room $room)
    {
        return redirect()->route('guest.image',compact('room'));
    }

     public function find(Request $request)
    {
        $search = $request->search;
        $rooms = Room::where(function($query) use ($search){
            $query->where('hotel_id','like',"%$search%")
            ->orwhere('room_number','like',"%$search%")
            ->orwhere('room_type','like',"%$search%")
             ->orwhere('size_m2','like',"%$search%")
              ->orwhere('view','like',"%$search%")
              ->orwhere('max_adult','like',"%$search%")
              ->orwhere('max_children','like',"%$search%")
              ->orwhere('price','like',"%$search%")
              ->orwhere('currency','like',"%$search%");
        })
        ->get();
        return view('admin.rooms.index',compact('rooms'));
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Room  $room
     * @return \Illuminate\Http\Response
     */
    public function edit(Room $room)
    {
        $amenities = Amenity::all();
        return view('admin.rooms.edit', compact('room','amenities'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateRoomRequest  $request
     * @param  \App\Models\Room  $room
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRoomRequest $request, Room $room)
    {
        $room->update([
            'hotel_id'=>$request['hotel_id'],
            'room_number'=>$request['room_number'],
            'room_type'=>$request['room_type'],
            'size_m2'=>$request['size_m2'],
            'view'=>$request['view'],
            'max_adult'=>$request['max_adult'],
            'max_children'=>$request['max_children'],
            'price'=>$request['price'],
            'currency'=>$request['currency'],
            'description'=>$request['description'],
        ]);
         if($request->has('amenities'))
        {
            $room->amenities()->sync($request->amenities);
        }
        return redirect()->route('admin.rooms.index')
        ->with('info','The room updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Room  $room
     * @return \Illuminate\Http\Response
     */
    public function destroy(Room $room)
    {
        $room->delete();
        return redirect()->route('admin.rooms.index')
        ->with('error','The room deleted successfully');
    }
    public function checkAccess($id)
    {
        if (auth()->check() && auth()->user()->role === 'customer') {
            // Customer - go to room details
            return redirect()->route('customer.room-details', $id);
        } else {
            // Guest or non-customer - go to login
            return redirect()->route('login')->with('message', 'Please login as customer to view room details');
        }
    }
    public function showDetails($id)
    {
        $room = Room::with(['amenities', 'images', 'beds','hotel.review'])->findOrFail($id);
        return view('customer.room-details', compact('room'));
    }
}
