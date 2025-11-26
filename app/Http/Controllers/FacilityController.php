<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Http\Requests\StoreFacilityRequest;
use App\Http\Requests\UpdateFacilityRequest;
use App\Models\Hotel;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index()
    {
        $facilities = Facility::with('hotels')->get();
        $hotels = Hotel::all();
        return view('admin.facilities.index', compact('facilities', 'hotels'));
    }

    public function create()
    {
        $hotels = Hotel::all();
        return view('admin.facilities.create', compact('hotels'));
    }

    public function store(StoreFacilityRequest $request)
    {
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'svg_icon' => 'required|string',
            'category' => 'required|string|max:255',
            'hotels' => 'required|array|min:1',
            'hotels.*' => 'exists:hotels,id'
        ]);

        // Create the facility
        $facility = Facility::create([
            'name' => $validated['name'],
            'svg_icon' => $validated['svg_icon'],
            'category' => $validated['category'],
        ]);

        // Attach multiple hotels
        $facility->hotels()->attach($validated['hotels']);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Facility created and assigned to hotels successfully');
    }

    public function show(Facility $facility)
    {
        //
    }

    public function find(Request $request)
    {
        $search = $request->search;
        $facilities = Facility::where(function($query) use ($search){
            $query->where('name','like',"%$search%")
            ->orwhere('category','like',"%$search%");
        })
        ->get();
        return view('admin.facilities.index',compact('facilities'));
    }

    public function edit(Facility $facility)
    {
        $hotels = Hotel::all();
        $selectedHotels = $facility->hotels->pluck('id')->toArray();
        return view('admin.facilities.edit', compact('facility', 'hotels', 'selectedHotels'));
    }

    public function update(UpdateFacilityRequest $request, Facility $facility)
    {
        // Validate the request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'svg_icon' => 'required|string',
            'category' => 'required|string|max:255',
            'hotels' => 'required|array|min:1',
            'hotels.*' => 'exists:hotels,id'
        ]);

        $facility->update([
            'name' => $validated['name'],
            'svg_icon' => $validated['svg_icon'],
            'category' => $validated['category'],
        ]);

        // Sync multiple hotels (replace existing with new selection)
        $facility->hotels()->sync($validated['hotels']);

        return redirect()->route('admin.facilities.index')
            ->with('success', 'Facility updated successfully!');
    }

    public function destroy(Facility $facility)
    {
        $facility->hotels()->detach();
        $facility->delete();
        return redirect()->route('admin.facilities.index')
            ->with('error', 'The facility deleted successfully');
    }
}