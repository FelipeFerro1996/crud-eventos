<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventResource extends JsonResource
{
     /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'starts_at' => $this->event_datetime->format('Y-m-d H:i:s'),
            'location' => $this->location,
            'subscribers_count' => $this->whenNotNull($this->registrations_count),
        ];
    }
}
