<?php

namespace App\Http\Resources\Faq;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FaqItemResource extends JsonResource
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
            'description' => $this->getDescription($locale),
            'is_featured' => $this->is_featured,
            'position' => $this->position,
            'section' => $this->when(
                $this->relationLoaded('faqSection'), 
                [
                    'id' => $this->faqSection->id,
                    'name' => $this->faqSection->getName($locale),
                    'position' => $this->faqSection->position
                ]
            )
        ];
    }
} 