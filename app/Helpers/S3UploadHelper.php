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
        // Build custom S3 disk with dynamic bucket name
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

        // Upload the file content to the custom S3 bucket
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
        // Build custom S3 disk with dynamic bucket name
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

        // Check if the file exists in the custom S3 bucket
        return $disk->exists($filePath);
    }
}
