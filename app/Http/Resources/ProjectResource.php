<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

class ProjectResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'image_path' => $this->image_path,
            'due_date' => $this->due_date,
            'status' => $this->status,
            'created_at' => (new Carbon($this->created_at))->format('d M, Y'),
            'updated_at' => (new Carbon($this->updated_at))->format('d M, Y'),
           'createdBy' => $this->whenLoaded('creator', function () {
                return [
                    'id'    => $this->creator->id,
                    'name'  => $this->creator->name,
                    'email' => $this->creator->email,
                ];
            }),

            'updatedBy' => $this->whenLoaded('updater', function () {
                return [
                    'id'    => $this->updater->id,
                    'name'  => $this->updater->name,
                    'email' => $this->updater->email,
                ];
            }),
        ];
    }
}
