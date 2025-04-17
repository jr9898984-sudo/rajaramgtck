<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;

class S3UploadHelper
{
    public static function uploadToCustomBucket($fileContent, $destinationPath, $bucketName = 'greentickhrbulkdownload')
    {
        $disk = Storage::build([
            'driver' => 's3',
            'key' => config('filesystems.disks.s3.key'),
            'secret' => config('filesystems.disks.s3.secret'),
            'region' => config('filesystems.disks.s3.region'),
            'bucket' => $bucketName,
            'url' => 'https://' . $bucketName . '.s3.' . config('filesystems.disks.s3.region') . '.amazonaws.com',
            'endpoint' => config('filesystems.disks.s3.endpoint'),
            'use_path_style_endpoint' => config('filesystems.disks.s3.use_path_style_endpoint', false),
        ]);

        $uploaded = $disk->put($destinationPath, $fileContent);

        return [
            'success' => $uploaded,
            'url' => $uploaded ? $disk->url($destinationPath) : null,
            'path' => $uploaded ? $destinationPath : null,
        ];
    }
}