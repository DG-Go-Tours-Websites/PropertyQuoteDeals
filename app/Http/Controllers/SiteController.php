<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Testimonial;
use App\Support\Site;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function __construct(private Site $site) {}

    public function home()
    {
        $category = $this->site->category();
        $areas = $this->publishedAreas()->get();

        return $category
            ? view('site.category', [
                'category' => $category,
                'faqs' => $category->faqs,
                'services' => $category->services()->where('is_published', true)->reorder()->orderByDesc('is_featured')->orderBy('sort')->get(),
                'areas' => $areas,
                'testimonials' => $this->publishedTestimonials()->orderBy('sort')->limit(4)->get(),
            ])
            : view('site.home', ['categories' => Category::published()->get(), 'faqs' => $this->siteFaqs(), 'areas' => $areas, 'testimonials' => $this->publishedTestimonials()->orderBy('sort')->limit(4)->get()]);
    }

    public function services()
    {
        $category = $this->requireCategory();

        return view('site.services', [
            'category' => $category,
            'services' => $category->services()->where('is_published', true)->reorder()->orderByDesc('is_featured')->orderBy('sort')->get(),
        ]);
    }

    public function service(Request $request, string $slug)
    {
        $category = $this->requireCategory();
        $service = $category->services()->where('slug', $slug)->firstOrFail();
        $preview = hash_equals($service->previewToken(), (string) $request->query('preview'));
        abort_unless($service->is_published || $preview, 404);

        return view('site.service', [
            'category' => $category,
            'service' => $service,
            'faqs' => $service->faqs,
            'related' => $service->related()->where('is_published', true)->get(),
            'preview' => ! $service->is_published,
        ]);
    }

    public function areas()
    {
        $areas = $this->publishedAreas()->get();
        abort_if($areas->isEmpty(), 404);

        return view('site.areas', ['areas' => $areas]);
    }

    public function area(string $slug)
    {
        return view('site.area', ['area' => $this->publishedAreas()->where('slug', $slug)->firstOrFail()]);
    }

    public function faqs()
    {
        return view('site.faqs', ['faqs' => $this->site->category()?->faqs ?? $this->siteFaqs()]);
    }

    public function reviews()
    {
        return view('site.reviews', ['testimonials' => $this->publishedTestimonials()->orderBy('sort')->get()]);
    }

    public function contact()
    {
        return $this->mainOnly() ?? view('site.contact', ['categories' => Category::published()->get(), 'faqs' => $this->siteFaqs()]);
    }

    public function page(string $slug)
    {
        return $this->mainOnly() ?? $this->pageView($slug);
    }

    private function pageView(string $slug)
    {
        $page = Page::where('slug', $slug)->where('is_published', true)->firstOrFail();

        // The About page has its own layout; its opening text still comes from the admin.
        return $slug === 'about'
            ? view('site.about', ['page' => $page, 'categories' => Category::published()->get(), 'faqs' => $this->siteFaqs()])
            : view('site.page', ['page' => $page]);
    }

    /** One sitemap per host, listing only that host's indexable URLs. */
    public function sitemap()
    {
        $category = $this->site->category();
        $url = fn (string $path) => $category ? $category->url($path) : Site::main($path);

        $paths = ['/', '/faqs'];
        if ($category) {
            $services = $category->services()->where('is_published', true)->pluck('slug');
            if ($services->isNotEmpty()) {
                $paths = [...$paths, '/services', ...$services->map(fn ($s) => "/services/{$s}")];
            }
        } else {
            $paths = [...$paths, '/contact', ...Page::where('is_published', true)->pluck('slug')->map(fn ($s) => "/{$s}")];
        }
        $areas = $this->publishedAreas()->pluck('slug');
        if ($areas->isNotEmpty()) {
            $paths = [...$paths, '/areas', ...$areas->map(fn ($s) => "/areas/{$s}")];
        }
        if ($this->publishedTestimonials()->exists()) {
            $paths[] = '/reviews';
        }

        return response()->view('site.sitemap', ['urls' => array_map($url, $paths)])->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $category = $this->site->category();
        $sitemap = $category ? $category->url('/sitemap.xml') : Site::main('/sitemap.xml');

        return response("User-agent: *\nDisallow: /admin\nDisallow: /thank-you\n\nSitemap: {$sitemap}\n")
            ->header('Content-Type', 'text/plain');
    }

    private function publishedAreas()
    {
        return Area::where('is_published', true)->where('category_id', $this->site->category()?->id)->orderBy('sort');
    }

    private function publishedTestimonials()
    {
        return Testimonial::where('is_published', true)
            ->when($this->site->category(), fn ($q, $c) => $q->where('category_id', $c->id));
    }

    private function siteFaqs()
    {
        return Faq::whereNull('category_id')->whereNull('service_id')->where('is_published', true)->orderBy('sort')->get();
    }

    private function requireCategory(): Category
    {
        return $this->site->category() ?? abort(404);
    }

    /** Company-wide pages have one address, on the main site. */
    private function mainOnly()
    {
        return $this->site->category() ? redirect()->away(Site::main(request()->path()), 301) : null;
    }
}
