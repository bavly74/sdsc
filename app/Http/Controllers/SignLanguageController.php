<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class SignLanguageController extends Controller
{
    public function index(){
        $basePath = public_path('source-data');

        $dictionary = [];

        if (!File::exists($basePath)) {
            return response()->json([
                'error' => 'source-data folder not found'
            ], 404);
        }

        foreach (File::allFiles($basePath) as $file) {

            if (strtolower($file->getExtension()) !== 'sigml') {
                continue;
            }

            $relativePath = $file->getRelativePathname();

            $relativePath = str_replace('\\', '/', $relativePath);

            $word = pathinfo(
                $file->getFilename(),
                PATHINFO_FILENAME
            );

            $dictionary[$word] = asset(
                'source-data/' . $relativePath
            );
        }

        return response()->json($dictionary);
    }
}
