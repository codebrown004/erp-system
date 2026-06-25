<?php

namespace App\Http\Resources\Organization;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'legal_name' => $this->legal_name,
            'base_currency' => $this->base_currency,
            'timezone' => $this->timezone,
            'locale' => $this->locale,
            'status' => $this->status,
            'branches_count' => $this->whenCounted('branches'),
            'departments_count' => $this->whenCounted('departments'),
            'warehouses_count' => $this->whenCounted('warehouses'),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
