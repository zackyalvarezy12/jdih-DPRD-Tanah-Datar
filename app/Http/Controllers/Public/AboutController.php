<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;

class AboutController extends Controller
{
    public function dasarHukum()
    {
        $page = AboutPage::where('page_key', 'dasar_hukum')->first();
        return view('public.about.dasar-hukum', compact('page'));
    }

    public function visiMisi()
    {
        $page = AboutPage::where('page_key', 'visi_misi')->first();
        return view('public.about.visi-misi', compact('page'));
    }

    public function strukturOrganisasi()
    {
        $page = AboutPage::where('page_key', 'struktur_organisasi')->first();
        return view('public.about.struktur-organisasi', compact('page'));
    }

    public function sejarah()
    {
        $page = AboutPage::where('page_key', 'sejarah')->first();
        return view('public.about.sejarah', compact('page'));
    }
}