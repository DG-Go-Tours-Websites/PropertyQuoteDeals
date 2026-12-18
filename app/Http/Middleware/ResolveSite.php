<?php

namespace App\Http\Middleware;

use App\Models\Category;
use App\Support\Site;
use Closure;
use Illuminate\Http\Request;

class ResolveSite
{
    public function __construct(private Site $site) {}

    public function handle(Request $request, Closure $next)
    {
        $host = strtolower($request->getHost());
        $domain = strtolower(config('site.domain'));
        $this->site->setCategory(null);

        if ($host === 'www.'.$domain) {
            return redirect()->away(Site::main($request->getRequestUri()), 301);
        }

        $main = config('site.main_subdomain');
        // The old main host (app.) permanently forwards to the root domain once the root is the main site.
        if (! $main && $host === 'app.'.$domain) {
            return redirect()->away(Site::main($request->getRequestUri()), 301);
        }

        if (str_ends_with($host, '.'.$domain) && $host !== strtolower($main.'.'.$domain)) {
            $subdomain = substr($host, 0, -strlen('.'.$domain));
            $category = Category::where('subdomain', $subdomain)->where('is_published', true)->first();
            abort_if(! $category, 404);
            $this->site->setCategory($category);

            // The admin lives on the main host only.
            if ($request->is('admin', 'admin/*')) {
                return redirect()->away(Site::main($request->getRequestUri()));
            }
        }

        return $next($request);
    }
}
