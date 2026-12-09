<?php

namespace App\Http\Controllers;

use App\Models\FaqSection;
use App\Models\FaqItem;
use App\Http\Resources\Faq\FaqSectionResource;
use App\Http\Resources\Faq\FaqItemResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class FaqController extends Controller
{
    /**
     * Gauti FAQ duomenis pagal tipo parametrą
     */
    public function index(Request $request): JsonResponse
    {
        $type = $request->get('type', 'all'); // all, featured, sections
        
        switch ($type) {
            case 'featured':
                // Gauti tik featured klausimus (home page)
                $featuredItems = FaqItem::where('status', 'ACTIVE')
                    ->where('is_featured', true)
                    ->with(['faqSection' => function ($query) {
                        $query->where('status', 'ACTIVE');
                    }])
                    ->orderBy('position', 'asc')
                    ->get();

                $data = $featuredItems->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'name' => $item->name, // Grąžinam visus vertimus
                        'description' => $item->description, // Grąžinam visus vertimus
                        'is_featured' => $item->is_featured,
                        'position' => $item->position,
                        'section' => $item->faqSection ? [
                            'id' => $item->faqSection->id,
                            'name' => $item->faqSection->name, // Grąžinam visus vertimus
                            'position' => $item->faqSection->position
                        ] : null
                    ];
                });

                return response()->json([
                    'success' => true,
                    'type' => 'featured',
                    'data' => $data
                ]);

            case 'sections':
                // Gauti tik skyrius be klausimų
                $sections = FaqSection::where('status', 'ACTIVE')
                    ->orderBy('position', 'asc')
                    ->get();

                $data = $sections->map(function ($section) {
                    return [
                        'id' => $section->id,
                        'name' => $section->name, // Grąžinam visus vertimus
                        'position' => $section->position,
                        'items_count' => $section->faqItems()->where('status', 'ACTIVE')->count()
                    ];
                });

                return response()->json([
                    'success' => true,
                    'type' => 'sections',
                    'data' => $data
                ]);

            case 'all':
            default:
                // Gauti visus skyrius su klausimais
                $sections = FaqSection::where('status', 'ACTIVE')
                    ->with(['faqItems' => function ($query) {
                        $query->where('status', 'ACTIVE')
                              ->orderBy('position', 'asc');
                    }])
                    ->orderBy('position', 'asc')
                    ->get();

                $data = $sections->map(function ($section) {
                    // Jei sekcija neturi aktyvių klausimų, ją praleisime
                    if ($section->faqItems->isEmpty()) {
                        return null;
                    }

                    return [
                        'id' => $section->id,
                        'name' => $section->name, // Grąžinam visus vertimus
                        'position' => $section->position,
                        'items' => $section->faqItems->map(function ($item) {
                            return [
                                'id' => $item->id,
                                'name' => $item->name, // Grąžinam visus vertimus
                                'description' => $item->description, // Grąžinam visus vertimus
                                'is_featured' => $item->is_featured,
                                'position' => $item->position,
                            ];
                        })
                    ];
                })->filter(); // Pašalinam null reikšmes

                return response()->json([
                    'success' => true,
                    'type' => 'all',
                    'data' => $data
                ]);
        }
    }
} 