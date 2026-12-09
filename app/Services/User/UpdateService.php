<?php

namespace App\Services\User;

use App\Models\DropPoint;
use App\Models\User;
use App\Support\DropPointWorkHours;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Services\File\StoreImageService;
use Illuminate\Support\Facades\Hash;
use App\Services\City\CityService;

class UpdateService
{


    private cityService $cityService;
    public function __construct(private StoreImageService $storeImageService, CityService $cityService)
    {
        $this->cityService = $cityService;
    }

    public function handle($request, $user): void
    {
        $this->updateUser($request, $user);
    }

    private function updateUser($request, $user): void
    {
        $user->update([
            'name' => $request->name,
            'surname' => $request->surname,
            'phone' => $request->phone,
            'email' => $request->email,
        ]);

        if ($request->has('dropPoint')) {
            $dropPointData = $request->get('dropPoint');
            $workHours = $dropPointData['work_hours'] ?? null;
            $dropPointUpdate = [
                'address' => $dropPointData['address'],
                'city' => $this->getCity($dropPointData['city']),
                'zip_code' => $dropPointData['zip_code'],
                'work_hours' => json_encode(is_array($workHours) ? DropPointWorkHours::toStorage($workHours) : null),
                'coordinates' => json_encode($dropPointData['coordinates'])
            ];

            // Priimamų siuntų tipai – keičiami tik tada, kai forma juos atsiunčia
            if (array_key_exists('accepted_shipment_types', $dropPointData)) {
                $types = array_values(array_intersect(
                    DropPoint::SHIPMENT_TYPES,
                    (array) $dropPointData['accepted_shipment_types'],
                ));
                $dropPointUpdate['accepted_shipment_types'] = json_encode($types ?: [DropPoint::SHIPMENT_STANDARD]);
            }

            $user->dropPoint()->update($dropPointUpdate);
        }

        if ($request->hasFile('drop_point_photo') && $user->dropPoint) {
            $this->storeDropPointPhoto($user->dropPoint, $request->file('drop_point_photo'));
        }

        if ($request->has('business_data')) {
            $businessData = $request->get('business_data');
            $updateData = [
                'business_name' => $businessData['business_name'] ?? null,
                'business_code' => $businessData['business_code'] ?? null,
                'business_phone' => $businessData['business_phone'] ?? $user->phone, // Use frontend business_phone or fallback to user phone
                'business_address' => $businessData['business_address'] ?? null,
                'business_city' => $businessData['business_city'] ?? null,
                'business_zip_code' => $businessData['business_zip_code'] ?? null,
                'vat_number' => $businessData['vat_number'] ?? null,
                'pickup_preference' => $businessData['pickup_preference'] ?? 'drop_point',
            ];
            
            // Remove null values to avoid overwriting existing data with null
            $updateData = array_filter($updateData, function($value) {
                return $value !== null;
            });
            
            $user->businessSender()->update($updateData);
        }

        if ($request->has('driver_data')) {
            $driverData = $request->get('driver_data');
            if (is_string($driverData)) {
                $decoded = json_decode($driverData, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $driverData = $decoded;
                }
            }

            \Log::info('UpdateService: updating driver data', [
                'user_id' => $user->id,
                'driver_data' => $driverData,
                'driver_has_relation' => (bool) $user->driver,
            ]);

            if (!$user->driver) {
                $createdDriver = $user->driver()->create([
                    'bank_account_number' => $driverData['bank_account_number'] ?? null,
                ]);
                \Log::info('UpdateService: created driver bank account', [
                    'user_id' => $user->id,
                    'bank_account_number' => $createdDriver?->bank_account_number,
                ]);
            } else {
                $user->driver()->update([
                    'bank_account_number' => $driverData['bank_account_number'] ?? null,
                ]);
                \Log::info('UpdateService: driver bank account after update', [
                    'user_id' => $user->id,
                    'bank_account_number' => $user->driver()->value('bank_account_number'),
                ]);
            }
        }

        if ($request->hasFile('image')) {
            $this->storeImageService->handle($user, $request->image);
        }
    }

    private function storeDropPointPhoto(DropPoint $dropPoint, UploadedFile $photo): void
    {
        $oldPhoto = $dropPoint->photo;
        $path = $photo->store('drop_point/'.$dropPoint->id, 'public');

        $dropPoint->update(['photo' => $path]);

        if ($oldPhoto && $oldPhoto !== $path) {
            Storage::disk('public')->delete($oldPhoto);
        }
    }

    private function getCity($city)
    {
        return $this->cityService->handle($city);
    }
}
