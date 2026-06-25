<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use App\Services\AdCodeGenerator;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AdServeController extends Controller
{
    public function __construct(private readonly AdCodeGenerator $generator)
    {
    }

    public function indexHtml(Request $request, Advertisement $advertisement): Response
    {
        $html = $this->generator
            ->renderHtml($advertisement, $request->getSchemeAndHttpHost())
            ->render();

        return response($html)->header('Content-Type', 'text/html');
    }

    public function scripts(Request $request, Advertisement $advertisement): Response
    {
        $js = $this->generator
            ->renderScript($advertisement, $request->getSchemeAndHttpHost())
            ->render();

        return response($js)->header('Content-Type', 'application/javascript');
    }
}
