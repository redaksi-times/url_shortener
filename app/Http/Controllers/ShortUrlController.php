<?php

namespace App\Http\Controllers;

use App\Models\Url;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;

class ShortUrlController extends Controller
{
    public function index()
    {
        $urls = Url::where('user_id',auth()->id)->latest()->get();
        return Inertia::render('ShortUrls/Index', ['urls' => $urls]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'original_url' => 'required|url',
        ]);

        $shortCode = Str::random(6);
        Url::create([
            'original_url' => $request->original_url,
            'short_code' => $shortCode,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('short_urls.index');
    }

    public function redirect($code)
    {
        $shortUrl = Url::where('short_code', $code)->firstOrFail();
        return redirect()->to($shortUrl->original_url);
    }
}
