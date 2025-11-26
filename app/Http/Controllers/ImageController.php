<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Http\Requests\StoreImageRequest;
use App\Http\Requests\UpdateImageRequest;

class ImageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        $images = Image::where('room_id', $id)->get();
        $paths = $images->pluck('paths'); 
        return view('admin.images.index',compact('images','paths','id'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($id)
    {
        return view('admin.images.create',compact('id'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreImageRequest  $request
     * @return \Illuminate\Http\Response
     */
        public function store(StoreImageRequest $request)
        {
            $room_id = $request->input('room_id');
            $room = Room::findOrFail($room_id);

            $imageData = [];

            if ($files = $request->file('images')) {
                foreach ($files as $file) {
                    $extension = $file->getClientOriginalExtension();
                    $filename = time() . '_' . uniqid() . '.' . $extension; 
                    $path = 'upload/rooms/';

                    if (!file_exists(public_path($path))) {
                        mkdir(public_path($path), 0777, true);
                    }

                    $file->move(public_path($path), $filename);

                    $imageData[] = [
                        'room_id' => $room->id,
                        'paths' => $path . $filename,
                    ];
                }
            }

            if (!empty($imageData)) {
                Image::insert($imageData);
            }

            return redirect()
                ->route('admin.rooms.index')
                ->with('success', 'Images uploaded successfully.');
        }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Image  $image
     * @return \Illuminate\Http\Response
     */
    public function show(Image $image)
    {
        $search = $image->search;
        $images = Image::where(function($query) use ($search){
            $query->where('id','like',"%$search%")
            ->orwhere('room_id','like',"%$search%")
            ->orwhere('path','like',"%$search%");
        })
        ->get();
        return redirect()->route('admin.images.index');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Image  $image
     * @return \Illuminate\Http\Response
     */
    public function edit(Image $image)
    {
        return view('admin.images.edit', compact('image'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateImageRequest  $request
     * @param  \App\Models\Image  $image
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateImageRequest $request, Image $image)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Image  $image
     * @return \Illuminate\Http\Response
     */
    public function destroy(Image $image)
    {
        $filePath = public_path($image->paths);

        if (File::exists($filePath)) {
            File::delete($filePath);
        }

        $image->delete();

        return redirect()
            ->route('admin.rooms.index')
            ->with('error', 'The image was deleted successfully.');
    }

}
