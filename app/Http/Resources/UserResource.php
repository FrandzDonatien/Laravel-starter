<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'uuid'         => $this->uuid,
            'name'         => $this->name,
            'email'        => $this->email,
            'role'         => $this->role,
            'role_label'   => $this->role,
            'status'       => $this->status,
            'status_label' => $this->status,
            'avatar_url'   => $this->avatar_url,
            'phone'        => $this->phone,
            'created_at'   => $this->created_at?->toISOString(),

            $this->mergeWhen($request->user()?->isAdmin(), [
                'email_verified_at' => $this->email_verified_at?->toISOString(),
                'updated_at'        => $this->updated_at?->toISOString(),
                'deleted_at'        => $this->deleted_at?->toISOString(),
            ]),
        ];
    }
}
