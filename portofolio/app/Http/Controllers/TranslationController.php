<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Traits\TranslateTrait;

class TranslationController extends Controller
{
    use TranslateTrait;

    /**
     * Handle translation request from various modules
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function translate(Request $request)
    {
        $request->validate([
            'text' => 'required|string',
        ]);

        $text = $request->text;
        
        try {
            $translations = $this->handleTranslation($text);
            return response()->json($translations);
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                'en' => 'Error'
            ], 500);
        }
    }
}
