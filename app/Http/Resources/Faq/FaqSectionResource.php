<?php

namespace App\Http\Resources\Faq;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FaqSectionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        $locale = $request->get('locale', app()->getLocale());
        
        return [
            'id' => $this->id,
            'name' => $this->getName($locale),
            'position' => $this->position,
            'items' => FaqItemResource::collection($this->whenLoaded('faqItems')),
            'items_count' => $this->when(
                $this->relationLoaded('faqItems'), 
                fn() => $this->faqItems->count(),
                fn() => $this->faqItems()->where('status', 'ACTIVE')->count()
            )
        ];
    }
} 