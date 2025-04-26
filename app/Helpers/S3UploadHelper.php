<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;

class S3UploadHelper
{
    /**
     * Upload a file to a custom S3 bucket.
     *
     * @param  string $fileContent Content of the file to upload.
     * @param  string $destinationPath Path where the file should be saved in S3.
     * @param  string $bucketName The S3 bucket name (defaults to 'greentickhrbulkdownload').
     * @return array Contains the success status and file URL.
     */
    public static function uploadToCustomBucket($fileContent, $destinationPath, $bucketName = 'greentickhrbulkdownload')
    {
        $disk = Storage::build([
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => $bucketName,
            'url' => 'https://' . $bucketName . '.s3.' . env('AWS_DEFAULT_REGION') . '.amazonaws.com',
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
        ]);

        $uploaded = $disk->put($destinationPath, $fileContent);

        return [
            'success' => $uploaded,
            'url' => $uploaded ? $disk->url($destinationPath) : null,
            'path' => $uploaded ? $destinationPath : null,
        ];
    }

    /**
     * Check if a file exists in a custom S3 bucket.
     *
     * @param  string $filePath The file path to check in S3.
     * @param  string $bucketName The S3 bucket name (defaults to 'greentickhrbulkdownload').
     * @return bool True if the file exists, otherwise false.
     */
    public static function fileExistsInCustomBucket($filePath, $bucketName = 'greentickhrbulkdownload')
    {
        $disk = Storage::build([
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => $bucketName,
            'url' => 'https://' . $bucketName . '.s3.' . env('AWS_DEFAULT_REGION') . '.amazonaws.com',
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
        ]);

        return $disk->exists($filePath);
    }
}
