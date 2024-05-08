<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VehicleTypeClickResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'vehicle_type_click_id' => $this->id,
            'user_id' => $this->user_id,
            'user' => new UserResource($this->whenLoaded('user')),
            'vehicle_type_id' => $this->vehicle_type_id,
            'vehicle_type' => new VehicleTypeResource($this->whenLoaded('vehicle_type')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
