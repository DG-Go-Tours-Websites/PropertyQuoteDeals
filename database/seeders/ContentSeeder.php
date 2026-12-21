<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Database\Seeder;

/** Safe to re-run: existing records are left alone. */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'brand_name' => 'Property Quote Deals',
            'home_h1' => 'Get Up to 3 Free Quotes From Local Companies',
            'home_intro' => "Tell us what you need and we'll match you with local, vetted companies. Compare their quotes and choose the one you like. It's free, with no obligation.",
            'home_seo_title' => 'Free Drain Cleaning & Pest Control Quotes Ireland',
            'home_seo_description' => 'Get up to 3 free quotes from local drain cleaning and pest control companies in the Midlands and across Ireland. Free to use, no obligation.',
        ] as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }

        $ids = ['home' => null];
        foreach (require __DIR__.'/data/categories.php' as $key => $data) {
            $category = Category::firstOrCreate(['slug' => $data['slug']], $data);
            $ids[$key] = $category->id;

            $servicesFile = __DIR__."/data/{$key}_services.php";
            foreach (file_exists($servicesFile) ? require $servicesFile : [] as $i => $service) {
                [$image, $alt] = (require __DIR__.'/data/service_images.php')[$service['slug']] ?? [null, null];
                $category->services()->firstOrCreate(['slug' => $service['slug']], $service + ['sort' => $i, 'is_published' => false, 'image' => $image, 'image_alt' => $alt]);
            }
        }

        foreach (require __DIR__.'/data/faqs.php' as $key => $faqs) {
            foreach ($faqs as $i => [$question, $answer]) {
                Faq::firstOrCreate(['category_id' => $ids[$key], 'question' => $question], ['answer' => $answer, 'sort' => $i]);
            }
        }

        foreach (require __DIR__.'/data/pages.php' as $slug => [$title, $body, $description]) {
            Page::firstOrCreate(['slug' => $slug], ['title' => $title, 'body' => $body, 'seo_description' => $description]);
        }

        foreach (['Mullingar', 'Westmeath'] as $name) {
            Area::firstOrCreate(['slug' => strtolower($name)], [
                'name' => $name, 'county' => 'Westmeath', 'is_published' => false,
                'intro' => "Draft: add genuine local information about {$name} before publishing.",
            ]);
        }
    }
}
