<?php

namespace App\MediaLibrary;

use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\PathGenerator;

class EncodedPathGenerator implements PathGenerator
{
    public function getPath(Media $media): string
    {
        $model = strtolower(class_basename($media->model_type));
        $date = optional($media->created_at)->format('Y-m-d') ?? now()->format('Y-m-d');

        return $model.'/'.$date.'/';
    }

    public function getPathForConversions(Media $media): string
    {
        return $this->getPath($media).'conversions/';
    }

    public function getPathForResponsiveImages(Media $media): string
    {
        return $this->getPath($media).'responsive-images/';
    }
}
