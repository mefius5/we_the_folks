<?php

namespace App\Http\Controllers;

use App\Models\AdEvent;
use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class TrackingController extends Controller
{
    public function store(Request $request, Advertisement $advertisement, string $type): Response
    {
        if (! in_array($type, AdEvent::TYPES, true)) {
            throw ValidationException::withMessages([
                'type' => "Unsupported tracking event type [{$type}].",
            ]);
        }

        $advertisement->events()->create([
            'type' => $type,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // 204: tracking beacons don't need a response body.
        return response()->noContent();
    }
}
