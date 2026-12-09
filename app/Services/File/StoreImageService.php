<?php

namespace App\Services\File;

use App\Models\File;
use Illuminate\Support\Facades\Storage;

class StoreImageService
{
    public function handle($model, $images): void
    {
        $this->store($model, $images);
    }

    private function store($model, $images)
    {
        if ($model->model_name === 'user') {
            // Check if user has image
            $file = $this->createOrUpdateUserImage($model);

            if (is_null($file)) {
                // If user not have image create new
                $this->create($model, $images);
            } else {
                // If user have image than update into new
                // Always update since we can't reliably compare file contents
                $this->update($model, $images, json_decode($file->images));
            }
        } elseif ($model->model_name === 'order') {
            $this->create($model, $images);
        }
    }

    private function saveImages($model, $images): array|string
    {
        // Debug: Log what we receive
        \Log::info('StoreImageService: Received images data', [
            'type' => gettype($images),
            'is_array' => is_array($images),
            'count' => is_array($images) ? count($images) : 'N/A',
            'first_item_type' => is_array($images) && !empty($images) ? gettype($images[0]) : 'N/A'
        ]);

        if (is_array($images)) {
            $fileNames = [];

            foreach ($images as $index => $image) {
                \Log::info('StoreImageService: Processing image', [
                    'index' => $index,
                    'type' => gettype($image),
                    'is_string' => is_string($image),
                    'is_object' => is_object($image),
                    'is_base64' => is_string($image) && strpos($image, 'data:image/') === 0,
                    'has_method' => is_object($image) && method_exists($image, 'getClientOriginalExtension')
                ]);

                if (is_string($image) && strpos($image, 'data:image/') === 0) {
                    // Handle base64 string
                    $fileName = $this->saveBase64Image($model, $image);
                    $fileNames[] = $fileName;
                    \Log::info('StoreImageService: Saved base64 image', ['filename' => $fileName]);
                } else {
                    // Handle UploadedFile object
                    if (is_object($image) && method_exists($image, 'getClientOriginalExtension')) {
                        $fileName = $this->getFileName($image);
                        Storage::disk('public')->put(
                            '/' . $model->model_name . '/' . $model->id . '/' . $fileName,
                            file_get_contents($image->getRealPath())
                        );
                        $fileNames[] = $fileName;
                        \Log::info('StoreImageService: Saved UploadedFile', ['filename' => $fileName]);
                    } else {
                        // Skip invalid image data
                        \Log::warning('StoreImageService: Skipping invalid image data', [
                            'type' => gettype($image),
                            'value' => is_string($image) ? substr($image, 0, 50) . '...' : 'Not a string'
                        ]);
                        continue;
                    }
                }
            }

            // Debug: Check if we have any valid filenames
            if (empty($fileNames)) {
                throw new \InvalidArgumentException('No valid images found in the provided data');
            }
            
            return $fileNames;
        }

        if (is_string($images) && strpos($images, 'data:image/') === 0) {
            // Handle single base64 string
            return $this->saveBase64Image($model, $images);
        }

        // Handle single UploadedFile object
        if (is_object($images) && method_exists($images, 'getClientOriginalExtension')) {
            $fileName = $this->getFileName($images);
            Storage::disk('public')->put(
                '/' . $model->model_name . '/' . $model->id . '/' . $fileName,
                file_get_contents($images->getRealPath())
            );
            return $fileName;
        }

        // If we get here, something is wrong with the input
        throw new \InvalidArgumentException('Invalid image data provided');
    }

    private function createOrUpdateUserImage($model)
    {
        return File::where('model_id', $model->id)
               ->where('model_type', get_class($model))
               ->first();
    }

    private function getFileName($image): string
    {
        // Generate unique filename to match the pattern used in saveBase64Image
        if (is_array($image)) {
            // If it's an array, we can't determine extension, use default
            return uniqid() . '.jpg';
        }
        
        $extension = $image->getClientOriginalExtension();
        return uniqid() . '.' . $extension;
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

    private function update($model, $images, $old_images)
    {
        $fileName = $this->saveImages($model, $images);
        $model->file()->update([
            File::COL_IMAGES => json_encode($fileName)
        ]);

        $this->deleteImage($model, $old_images);
    }

    private function deleteImage($model, $image)
    {
        if (Storage::disk('public')->exists(
            '/' . $model->model_name . '/' . $model->id . '/' . $image
        )) {
            Storage::disk('public')->delete(
                '/' . $model->model_name . '/' . $model->id . '/' . $image
            );
        }
    }
}
