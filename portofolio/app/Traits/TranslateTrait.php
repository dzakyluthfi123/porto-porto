<?php

namespace App\Traits;

use Stichoza\GoogleTranslate\GoogleTranslate;
use Illuminate\Support\Facades\Log;

trait TranslateTrait
{
    /**
     * Handle multi-language translation using Google Translate
     * 
     * @param string $text
     * @return array
     */
    public function handleTranslation($text)
    {
        if (!$text || strlen($text) < 2) {
            return [];
        }

        $langs = [
            'en' => 'en'
        ];
        
        $results = [];
        
        // Modern Browser-like headers to avoid being blocked by Google on production servers.
        $userAgents = [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/121.0.0.0 Safari/537.36',
            'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36'
        ];

        foreach ($langs as $key => $code) {
            try {
                // Random delay between requests to mimic human behavior (0.4 to 0.8 seconds)
                if (count($results) > 0) {
                    usleep(rand(400000, 800000));
                }
                
                $options = [
                    'timeout' => 15,
                    'headers' => [
                        'User-Agent' => $userAgents[array_rand($userAgents)],
                        'Accept'     => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
                        'Accept-Language' => 'en-US,en;q=0.5',
                        'Referer' => 'https://translate.google.com/',
                    ],
                    'verify' => false,
                ];
                
                $tr = new GoogleTranslate();
                $tr->setSource('id');
                $tr->setTarget($code);
                $tr->setOptions($options);
                
                $translated = $tr->translate($text);
                
                if ($translated) {
                    $results[$key] = $translated;
                } else {
                    $results[$key] = $text; // Fallback to original
                }
                
            } catch (\Exception $e) {
                Log::error("Translation failed for [{$key}] in production. Error: " . $e->getMessage());
                $results[$key] = $text; // Fallback to original text on failure
            }
        }

        return $results;
    }
}
