<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id"=> $this->id,
            "name"=> $this->name,
            "category_id"=> $this->category_id,
            "name_category"=> $this->category->name, //Gracies a la relació entre tasques i categories, podem accedir al nom de la categoria associada a la tasca
        ];
    }
}
