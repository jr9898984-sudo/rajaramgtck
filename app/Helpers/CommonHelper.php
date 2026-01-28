<?php

namespace App\Helpers;

class CommonHelper
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }


    public static function getPlaceholderImage($extension)
    {
        // Convert extension to lowercase
        $extension = strtolower($extension);

        // Define placeholder image paths
        $filePaths = [
            'image' => '../assets/images/layouts/page-7/image2.svg',
            'pdf' => '../assets/images/layouts/page-7/pdf.png',
            'word' => '../assets/images/layouts/page-7/doc.png',
            'excel' => '../assets/images/layouts/page-7/excel.png',
            'default' => '../assets/images/layouts/page-7/nofiles.png',
            'png'  => '../assets/images/layouts/page-7/image2.svg',
            'jpg'  => '../assets/images/layouts/page-7/image2.svg',
            'jpeg' => '../assets/images/layouts/page-7/image2.svg',
            'svg'  => '../assets/images/layouts/page-7/image2.svg',
            'doc'  => '../assets/images/layouts/page-7/doc.png',
            'docx' => '../assets/images/layouts/page-7/doc.png',
        ];

        // File type categories
        $imageExts = ['png', 'jpg', 'jpeg', 'svg', 'avif', 'webp'];
        $wordExts = ['doc', 'docx'];
        $excelExts = ['xls', 'xlsx', 'xlsm'];

        // Determine file type and return appropriate placeholder
        return in_array($extension, $imageExts) ? $filePaths['image'] :
            (in_array($extension, $wordExts) ? $filePaths['word'] :
                (in_array($extension, $excelExts) ? $filePaths['excel'] :
                    ($extension === 'pdf' ? $filePaths['pdf'] : $filePaths['default'])));
    }

     public static function toRoman($num)
    {
        $map = [
            'M'  => 1000,
            'CM' => 900,
            'D'  => 500,
            'CD' => 400,
            'C'  => 100,
            'XC' => 90,
            'L'  => 50,
            'XL' => 40,
            'X'  => 10,
            'IX' => 9,
            'V'  => 5,
            'IV' => 4,
            'I'  => 1
        ];

        $result = '';

        foreach ($map as $roman => $value) {
            while ($num >= $value) {
                $result .= $roman;
                $num -= $value;
            }
        }

        return $result;
    }
}
