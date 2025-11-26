<?php

namespace App\Http\Controllers;

use App\Models\Bed;
use App\Http\Requests\StoreBedRequest;
use App\Http\Requests\UpdateBedRequest;
use Illuminate\Http\Request;

class BedController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $beds = Bed::all();
        return view('admin.beds.index',compact('beds'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.beds.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreBedRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreBedRequest $request)
    {
        $bed = new Bed();
        $bed->room_id=$request->room_id;
        $bed->bed_type=$request->bed_type;
        $bed->count=$request->count;
        $bed->save();
        return redirect()->route('admin.beds.index')
        ->with('success','The bed created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Bed  $bed
     * @return \Illuminate\Http\Response
     */
    public function show(Bed $bed)
    {
        //
    }

    public function find(Request $request)
    {
        $search = $request->search;
        $beds = Bed::where(function($query) use ($search){
            $query->where('room_id','like',"%$search%")
            ->orwhere('bed_type','like',"%$search%")
            ->orwhere('count','like',"%$search%");
        })
        ->get();
        return view('admin.beds.index',compact('beds'));
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Bed  $bed
     * @return \Illuminate\Http\Response
     */
    public function edit(Bed $bed)
    {
        return view('admin.beds.edit', compact('bed'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateBedRequest  $request
     * @param  \App\Models\Bed  $bed
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateBedRequest $request, Bed $bed)
    {
        $bed->update([
            'room_id'=>$request['room_id'],
            'bed_type'=>$request['bed_type'],
            'count'=>$request['count'],
        ]);
        return redirect()->route('admin.beds.index')
        ->with('info','The bed updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Bed  $bed
     * @return \Illuminate\Http\Response
     */
    public function destroy(Bed $bed)
    {
        $bed->delete();
        return redirect()->route('admin.beds.index')
        ->with('error','The bed deleted successfully');
    }
}
