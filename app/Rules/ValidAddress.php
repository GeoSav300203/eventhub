<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ValidAddress implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $key = 'address:' . md5(strtolower(trim($value)));
        $found = Cache::get($key);

        if ($found === null) {
            // Allows one request every 2 seconds, safely under the limit
            if (! Cache::add('nominatim-throttle', true, 2)) {
                $fail('Please wait a moment and try again.');
                return;
            }

            try {
                $response = Http::withUserAgent(config('services.nominatim.user_agent'))
                    ->timeout(5)
                    ->get('https://nominatim.openstreetmap.org/search', [
                        'q' => $value,
                        'format' => 'jsonv2',
                        'limit' => 1,
                    ])
                    ->throw();
            } catch (\Exception $e) {
                report($e); // details go to storage/logs/laravel.log
                $fail('The address could not be checked right now.');
                return;
            }

            $found = ! empty($response->json());
            Cache::put($key, $found, now()->addDays(30));
        }

        if (! $found) {
            $fail('We could not find that address.');
        }
    }
}