<?php
// app/Http/Resources/ProjectInfoForMapResource.php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProjectInfoForMapResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'coordinates' => $this->coordinates,
            'offer' => $this->whenLoaded('offer', fn() => [
                'id' => $this->offer->id,
                'prestation_type'=> $this->offer->prestation_type
            ]),
        ];
    }
}