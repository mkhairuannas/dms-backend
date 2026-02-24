<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DocumentResource extends JsonResource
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
            'title' => $this->title,
            'access_level' => $this->access_level,
            // Hide the actual path, just show the secure download URL
            'download_url' => route('documents.download', $this->id),
            'category' => $this->category ? $this->category->title : 'Uncategorized',
            'department' => $this->department ? $this->department->name : 'General',
            'uploaded_at' => $this->created_at->format('d M Y'),
            
            'uploader' => $this->uploader ? $this->uploader->name : 'System',
        ];
    }
}
