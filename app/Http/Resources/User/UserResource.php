<?php

namespace App\Http\Resources\User;

use App\Http\Resources\Driver\DriverResource;
use App\Http\Resources\DropPoint\DropPointResource;
use App\Http\Resources\BusinessSender\BusinessSenderResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $imageFile = $this->file()->first();
        \Log::info('UserResource: resolved image', [
            'user_id' => $this->id,
            'has_file' => (bool) $imageFile,
            'image_value' => $imageFile?->images,
        ]);

        $result = [
            'id' => $this->id,
            'name' => $this->name,
            'surname' => $this->surname,
            'email' => $this->email,
            'phone' => $this->phone,
            'token' => $this->token?->token,
            'roles' => $this->roles->pluck('name'),
            'image' => $imageFile ? $imageFile->images : null,
            'expire_at' => $this->expire_at,
        ];

        if ($this->hasRole('Driver')) {
            $result['script'] = secure_asset('js/enable-push.js');
            $result['driver'] = new DriverResource($this->driver);
        }

        if ($this->hasRole('Sender')) {
            $result['sender_id'] = $this->sender ? $this->sender->id : null;
        }

        if($this->hasRole('DropPoint')) {
            $result['dropPoint'] = new DropPointResource($this->dropPoint);
        }

        if($this->hasRole('BusinessSender')) {
            $result['business_data'] = new BusinessSenderResource($this->businessSender);
        }

        return $result;
    }
}
