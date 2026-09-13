<?php

namespace Amanah\Common\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ArticleResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'load_text' => $this->load_text,
            'url' => $this->url,
            'type' => $this->type,
            'language' => $this->language,
            'published_at' => $this->published_at ? $this->published_at->toIso8601String() : null,
        ];
    }
}
