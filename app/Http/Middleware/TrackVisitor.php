<?php
namespace App\Http\Middleware;

use App\Models\Statistic;
use Closure;
use Illuminate\Http\Request;

class TrackVisitor
{
    public function handle(Request $request, Closure $next)
    {
        // Hanya catat untuk non-admin dan non-bot
        if (!$request->is('admin/*') && !$this->isBot($request)) {
            Statistic::create([
                'ip_address' => $request->ip(),
                'page_url'   => $request->path(),
                'user_agent' => $request->userAgent(),
                'referer'    => $request->header('referer'),
                'visit_date' => now()->toDateString(),
            ]);
        }

        return $next($request);
    }

    private function isBot(Request $request): bool
    {
        $bots = ['bot', 'crawl', 'spider', 'slurp', 'facebookexternalhit'];
        $ua   = strtolower($request->userAgent() ?? '');
        
        foreach ($bots as $bot) {
            if (str_contains($ua, $bot)) return true;
        }
        return false;
    }
}