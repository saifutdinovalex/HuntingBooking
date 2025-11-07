<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @property int $id
 * @property string $tour_name
 * @property string $hunter_name
 * @property int $guide_id
 * @property \Carbon\Carbon $date
 * @property int $participants_count
 * @property \Carbon\Carbon $created_at
 */
class HuntingBookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tour_name' => $this->tour_name,
            'hunter_name' => $this->hunter_name,
            'guide_id' => $this->guide_id,
            'date' => $this->date->format('Y-m-d'),
            'participants_count' => $this->participants_count,
            'created_at' => $this->created_at->toISOString(),
        ];
    }
}