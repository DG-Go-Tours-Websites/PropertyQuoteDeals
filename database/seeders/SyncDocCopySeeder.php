<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Faq;
use App\Models\Setting;
use Illuminate\Database\Seeder;

/**
 * One-off: overwrites the copy that comes from "Property Quote Deal - Website Content" with the
 * current text in database/seeders/data. ContentSeeder never updates existing rows, so run this
 * (php artisan db:seed --class=SyncDocCopySeeder --force) after changing that copy. It replaces
 * edits made in the admin to the same fields.
 */
class SyncDocCopySeeder extends Seeder
{
    public function run(): void
    {
        Setting::put('home_intro', "Tell us what you need and we'll match you with local, vetted companies. Compare their quotes and choose the one you like. It's free, with no obligation.");

        $ids = ['home' => null];
        foreach (require __DIR__.'/data/categories.php' as $key => $data) {
            $category = Category::where('slug', $data['slug'])->first();
            if ($category) {
                $category->update(['content' => $data['content'], 'form' => $data['form']]);
                $ids[$key] = $category->id;
            }
        }

        foreach (require __DIR__.'/data/faqs.php' as $key => $faqs) {
            if (! array_key_exists($key, $ids)) {
                continue;
            }
            foreach ($faqs as $i => [$question, $answer]) {
                Faq::updateOrCreate(['category_id' => $ids[$key], 'question' => $question], ['answer' => $answer, 'sort' => $i]);
            }
        }
        Faq::whereNull('category_id')->where('question', 'What should I ask a company before I agree?')->delete();
    }
}
