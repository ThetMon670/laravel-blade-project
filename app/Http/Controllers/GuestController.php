<?php

namespace App\Http\Controllers;

use Log;
use App\Models\Bed;
use App\Models\Room;
use App\Models\Hotel;
use App\Models\Image;
use App\Models\Facility;
use App\Models\HotelReview;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    // GuestController.php
    public function welcome(Request $request)
    {
        $rooms  = Room::all();
        $images = Image::all();
        $facilities = Facility::all();
        return view('welcome', compact('rooms', 'images','facilities'));
    }
    
    public function filter(Request $request)
    {
        $query = Room::with('hotel');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('hotel', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('guest')) {
            switch ($request->guest) {
                case 'no_child':
                    $query->where('max_children', 0);
                    break;

                case 'children_1_5':
                    $query->whereBetween('max_children', [1, 5]);
                    break;

                case 'family_3_5':
                    $query->whereBetween('max_adult', [2, 5])
                        ->whereBetween('max_children', [1, 3]);
                    break;

                case 'two_adult':
                    $query->where('max_adult', 2);
                    break;

                case 'one_adult':
                    $query->where('max_adult', 1);
                    break;
            }
        }

        if ($request->filled('price')) {
            if ($request->price === 'above_100000') {
                $query->where('price', '>', 100000);
            } elseif ($request->price === 'below_100000') {
                $query->where('price', '<', 100000);
            }
        }

        $rooms = $query->get();
        $images = Image::whereIn('room_id', $rooms->pluck('id')->toArray())->get();
        return view('welcome', compact('rooms', 'images'));
    }

    public function bed(Request $request)
    {
        $request->validate([
            'bed' => 'required|integer|min:1',
        ]);

        $bedCount = $request->bed;

        $rooms = Room::with(['beds', 'images'])
            ->whereHas('beds', function ($query) use ($bedCount) {
                $query->select('room_id')
                    ->groupBy('room_id')
                    ->havingRaw('SUM(count) = ?', [$bedCount]);
            })
            ->get();

        $images = Image::whereIn('room_id', $rooms->pluck('id'))->get();

        return view('welcome', compact('rooms', 'images'));
    }

    public function about()
    {
         $hotelReviews = HotelReview::all();
         return view('guest.about', compact('hotelReviews'));
    }        
}
