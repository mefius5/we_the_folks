<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdvertisementRequest;
use App\Models\Advertisement;
use App\Services\AdCodeGenerator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdvertisementController extends Controller
{
    public function __construct(private readonly AdCodeGenerator $generator)
    {
    }


    public function index(Request $request): JsonResponse
    {
        $ads = Advertisement::query()
            ->withCount([
                'events as impressions_count' => fn ($q) => $q->where('type', 'impression'),
                'events as clicks_count' => fn ($q) => $q->where('type', 'click'),
            ])
            ->latest()
            ->get()
            ->map(fn (Advertisement $ad) => $this->present($ad, $request));

        return response()->json(['data' => $ads]);
    }


    public function store(StoreAdvertisementRequest $request): JsonResponse
    {
        $path = $request->file('image')->store('ads', 'public');

        $ad = Advertisement::create([
            'text' => $request->string('text'),
            'image_path' => $path,
            'target_url' => $request->input('target_url'),
        ]);

        return response()->json([
            'data' => $this->present($ad, $request),
        ], 201);
    }

    private function present(Advertisement $ad, Request $request): array
    {
        $baseUrl = $request->getSchemeAndHttpHost();

        return [
            'id' => $ad->id,
            'text' => $ad->text,
            'target_url' => $ad->target_url,
            'image_url' => $this->generator->imageUrl($ad, $baseUrl),
            'impressions' => (int) ($ad->impressions_count ?? 0),
            'clicks' => (int) ($ad->clicks_count ?? 0),
            'created_at' => $ad->created_at?->toIso8601String(),
            'code' => [
                'html_url' => $this->generator->htmlUrl($ad, $baseUrl),
                'script_url' => $this->generator->scriptUrl($ad, $baseUrl),
                'index_html' => $this->generator->renderHtml($ad, $baseUrl)->render(),
                'scripts_js' => $this->generator->renderScript($ad, $baseUrl)->render(),
            ],
        ];
    }
}
