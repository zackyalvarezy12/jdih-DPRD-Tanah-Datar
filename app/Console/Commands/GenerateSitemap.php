<?php

namespace App\Console\Commands;

use App\Models\Document;
use App\Models\News;
use DOMDocument;
use DOMElement;
use Illuminate\Console\Command;

class GenerateSitemap extends Command
{
    protected $signature   = 'sitemap:generate';
    protected $description = 'Generate sitemap.xml';

    public function handle(): void
    {
        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;

        $urlset = $dom->createElement('urlset');
        $urlset->setAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $dom->appendChild($urlset);

        // Halaman statis
        $this->addUrl($dom, $urlset, '/', null, 'daily', 1.0);
        $this->addUrl($dom, $urlset, '/dokumen', null, null, 0.9);
        $this->addUrl($dom, $urlset, '/berita', null, null, 0.8);
        $this->addUrl($dom, $urlset, '/grafik', null, null, 0.7);
        $this->addUrl($dom, $urlset, '/e-tamu', null, null, 0.6);

        // Dokumen
        Document::published()->each(function ($doc) use ($dom, $urlset) {
            $this->addUrl($dom, $urlset, "/dokumen/{$doc->slug}", $doc->updated_at, null, 0.8);
        });

        // Berita
        News::where('is_published', true)->each(function ($news) use ($dom, $urlset) {
            $this->addUrl($dom, $urlset, "/berita/{$news->slug}", $news->updated_at, null, 0.7);
        });

        $dom->save(public_path('sitemap.xml'));

        $this->info('Sitemap berhasil dibuat: public/sitemap.xml');
    }

    private function addUrl(
        DOMDocument $dom,
        DOMElement $urlset,
        string $path,
        mixed $lastModified = null,
        ?string $changeFrequency = null,
        ?float $priority = null
    ): void {
        $url = $dom->createElement('url');
        $urlset->appendChild($url);

        $url->appendChild($dom->createElement('loc', url($path)));

        if ($lastModified) {
            $url->appendChild($dom->createElement('lastmod', $lastModified->toAtomString()));
        }

        if ($changeFrequency) {
            $url->appendChild($dom->createElement('changefreq', $changeFrequency));
        }

        if ($priority !== null) {
            $url->appendChild($dom->createElement('priority', number_format($priority, 1, '.', '')));
        }
    }
}
