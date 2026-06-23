<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Infographic;

class InfographicController extends Controller
{
    public function index()
    {
        $infographics = Infographic::published()->latest()->paginate(12);
        return view('public.infographics.index', compact('infographics'));
    }

    public function show(string $slug)
    {
        $infographic = Infographic::published()->where('slug', $slug)->firstOrFail();
        return view('public.infographics.show', compact('infographic'));
    }
}