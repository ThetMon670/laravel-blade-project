<?php

namespace App\Http\Controllers;

use App\Models\Amenity;
use Illuminate\Http\Request;

class AmenityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $amenities = Amenity::all();
        return view('admin.amenities.index',compact('amenities'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.amenities.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>['required','string','max:255'],
        ]);
        $amenity = new Amenity();
        $amenity->name=$request->name;
        $amenity->save();
        return redirect()->route('admin.amenities.index')
        ->with('success','The amenity created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    public function find(Request $request)
    {
        $search = $request->search;
        $amenities = Amenity::where(function($query) use ($search){
            $query->where('name','like',"%$search%");
        })
        ->get();
        return redirect()->route('admin.amenities.index');
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $amenities = Amenity::find($id);
        return view('admin.amenities.edit', compact('amenities'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $amenity = Amenity::findOrFail($id);
        $validated=$request->validate([
            'name'=>['required','string','max:255'],
        ]); 
        $amenity->update([
            'name'=>$validated['name'],
        ]);
        return redirect()->route('admin.amenities.index')
        ->with('info','The amenity updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $amenities=Amenity::find($id);
        $amenities->delete();
        return redirect()->route('admin.amenities.index')
        ->with('error','The amenity deleted successfully');
    }
}
