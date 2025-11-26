<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class RoomResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        // return parent::toArray($request);
        return [
            "id"=>$this->id,
            "hotel_id"=>
            [
                "id"=>$this->hotel->id,
                "name"=>$this->hotel->name,
            ],
            "room_number"=>$this->room_number,
            "room_type_id"=>
            [
                "id"=>$this->room_type->id,
                "name"=>$this->room_type->name,
                "description"=>$this->room_type->description,
                "capacity"=>$this->room_type->capacity,
                "price"=>$this->room_type->price,
            ],
        ];
    }
}
