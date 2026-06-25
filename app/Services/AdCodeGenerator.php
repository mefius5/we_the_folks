<?php

namespace App\Services;

use App\Models\Advertisement;
use Illuminate\Contracts\View\View;

class AdCodeGenerator
{
    public function renderHtml(Advertisement $ad, string $baseUrl): View
    {
        return view('ads.index', [
            'ad' => $ad,
            'baseUrl' => $baseUrl,
            'imageUrl' => $this->imageUrl($ad, $baseUrl),
            'scriptUrl' => $this->scriptUrl($ad, $baseUrl),
        ]);
    }

    public function renderScript(Advertisement $ad, string $baseUrl): View
    {
        return view('ads.scripts', [
            'ad' => $ad,
            'trackUrl' => "{$baseUrl}/api/advertisements/{$ad->id}/events",
        ]);
    }

    public function htmlUrl(Advertisement $ad, string $baseUrl): string
    {
        return "{$baseUrl}/ads/{$ad->id}/index.html";
    }

    public function scriptUrl(Advertisement $ad, string $baseUrl): string
    {
        return "{$baseUrl}/ads/{$ad->id}/scripts.js";
    }

    public function imageUrl(Advertisement $ad, string $baseUrl): string
    {
        return "{$baseUrl}/storage/{$ad->image_path}";
    }
}
