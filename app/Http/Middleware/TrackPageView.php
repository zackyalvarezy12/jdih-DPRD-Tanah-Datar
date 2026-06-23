<?php
namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;

class TrackPageView
{
    // Daftar route yang dikecualikan
    private array $except = [
        'admin/*', 'login', 'logout', 'register',
        '_debugbar/*', 'telescope/*',
    ];

    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if ($this->shouldTrack($request)) {
            $this->record($request);
        }

        return $response;
    }

    private function shouldTrack(Request $request): bool
    {
        // Skip admin, bot, ajax
        if ($request->ajax() || $request->wantsJson()) return false;
        if ($this->isBot($request->userAgent() ?? ''))  return false;

        foreach ($this->except as $pattern) {
            if ($request->is($pattern)) return false;
        }
        return true;
    }

    private function record(Request $request): void
    {
        $ua     = $request->userAgent() ?? '';
        $device = $this->detectDevice($ua);

        PageView::create([
            'url'        => $request->path(),
            'page_title' => null,
            'ip_address' => $request->ip(),
            'user_agent' => substr($ua, 0, 255),
            'referer'    => $request->header('referer'),
            'device'     => $device,
            'view_date'  => now()->toDateString(),
        ]);
    }

    private function detectDevice(string $ua): string
    {
        $ua = strtolower($ua);
        if (str_contains($ua, 'mobile') || str_contains($ua, 'android')) return 'mobile';
        if (str_contains($ua, 'tablet') || str_contains($ua, 'ipad'))    return 'tablet';
        return 'desktop';
    }

    private function isBot(string $ua): bool
    {
        $bots = ['bot', 'crawl', 'spider', 'slurp', 'facebookexternalhit',
                 'lighthouse', 'headless', 'wget', 'curl'];
        $ua   = strtolower($ua);
        foreach ($bots as $bot) {
            if (str_contains($ua, $bot)) return true;
        }
        return false;
    }
}