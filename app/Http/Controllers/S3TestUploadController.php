<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class S3TestUploadController extends Controller
{
    /**
     * Upload a dummy file to S3 for testing.
     */
    public function uploadDummyFile(Request $request)
    {
        $bucket = config('filesystems.disks.s3.bucket');
        $filename = 'test/dummy_file_' . date('Ymd_His') . '.txt';
        $content = "This is a test file uploaded at " . now();

        try {
            $result = Storage::disk('s3')->put($filename, $content);
            if ($result) {
                // Generate S3 URL (using helper if available)
                $url = method_exists($this, 'getS3ObjectUrl') ? $this->getS3ObjectUrl($filename) : Storage::disk('s3')->url($filename);
                return response()->json([
                    'success' => true,
                    'message' => 'Dummy file uploaded successfully!',
                    'file' => $filename,
                    'url' => $url,
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to upload dummy file.'
                ], 500);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Exception: ' . $e->getMessage(),
            ], 500);
        }
    }
}
