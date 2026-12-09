<?php

namespace App\Services\File;

use App\Models\File;
use Illuminate\Support\Facades\Storage;

class BusinessImageService
{
    public function handle($model, $images): void
    {
        $this->store($model, $images);
    }

    private function store($model, $images)
    {
        // Business orders always create new images (no updates)
        $this->create($model, $images);
    }

    private function saveImages($model, $images): array|string
    {
        if (is_array($images)) {
            $fileNames = [];

            foreach ($images as $image) {
                if (is_string($image) && strpos($image, 'data:image/') === 0) {
                    // Handle base64 string from business frontend
                    $fileName = $this->saveBase64Image($model, $image);
                } else {
                    // Skip non-base64 images for business
                    continue;
                }
                $fileNames[] = $fileName;
            }

            return $fileNames;
        }

        if (is_string($images) && strpos($images, 'data:image/') === 0) {
            // Handle single base64 string
            return $this->saveBase64Image($model, $images);
        }

        // Business only handles base64 strings
        throw new \InvalidArgumentException('Business service only handles base64 image strings');
    }

    private function saveBase64Image($model, $base64String): string
    {
        // Extract image data and extension from base64 string
        $imageData = explode(',', $base64String);
        $imageExtension = explode('/', explode(';', $imageData[0])[0])[1];
        $imageContent = base64_decode($imageData[1]);
        
        // Generate unique filename
        $fileName = uniqid() . '.' . $imageExtension;
        
        // Save to storage
        Storage::disk('public')->put(
            '/' . $model->model_name . '/' . $model->id . '/' . $fileName,
            $imageContent
        );
        
        return $fileName;
    }

    private function create($model, $images)
    {
        $fileName = $this->saveImages($model, $images);
        $model->file()->create([
            File::COL_IMAGES => json_encode($fileName)
        ]);
    }
}
