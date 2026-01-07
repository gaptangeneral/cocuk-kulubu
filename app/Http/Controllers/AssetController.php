<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AssetController extends Controller
{
    public function show($path)
    {
        // Sanitize path to prevent traversal
        $path = str_replace('..', '', $path);
        
        // Check if file exists in 'public' disk (storage/app/public)
        if (Storage::disk('public')->exists($path)) {
            return response()->file(Storage::disk('public')->path($path));
        }

        abort(404);
    }
}
