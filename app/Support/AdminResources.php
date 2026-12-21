<?php

namespace App\Support;

use App\Models\Area;
use App\Models\Category;
use App\Models\Company;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Validation\Rule;

/**
 * The content types managed by ResourceController.
 * Field: [name, label, type, rules, options, help]. "content.h1" edits the h1 key of the JSON column "content".
 */
class AdminResources
{
    public static function all(): array
    {
        return ['services' => 'Services', 'categories' => 'Service categories', 'areas' => 'Service areas', 'pages' => 'Pages',
            'faqs' => 'FAQs', 'testimonials' => 'Testimonials', 'companies' => 'Partner companies', 'users' => 'Users'];
    }

    public static function get(string $key, ?object $record = null): array
    {
        $categories = fn () => Category::orderBy('sort')->pluck('name', 'id')->all();
        $seo = [
            self::f('seo_title', 'SEO title', 'text', 'nullable|max:70', help: 'About 60 characters.'),
            self::f('seo_description', 'SEO description', 'textarea', 'nullable|max:320', help: 'About 155 characters.'),
        ];
        $published = self::f('is_published', 'Published', 'checkbox');
        $sort = self::f('sort', 'Order', 'number', 'nullable|integer|min:0|max:9999');
        $unique = fn (string $table, string $scope = 'category_id') => Rule::unique($table, 'slug')->ignore($record?->id)
            ->where(fn ($q) => $scope ? $q->where($scope, request($scope)) : $q);
        $slug = fn (string $table, string $scope = '') => self::f('slug', 'URL slug', 'text', ['required', 'alpha_dash:ascii', 'max:80', $unique($table, $scope)], help: 'Lower-case words with hyphens. Left blank, it is made from the name.');

        return match ($key) {
            'services' => [
                'model' => Service::class, 'title' => 'name', 'columns' => ['name' => 'Name', 'category.name' => 'Category'],
                'toggles' => ['is_published' => 'Published', 'is_featured' => 'Featured'], 'sortable' => 'category_id',
                'fields' => [
                    self::f('category_id', 'Category', 'select', 'required|exists:categories,id', $categories),
                    self::f('name', 'Name', 'text', 'required|max:120'),
                    $slug('services', 'category_id'),
                    self::f('summary', 'Short summary', 'textarea', 'nullable|max:500'),
                    self::f('body', 'Description', 'textarea', 'nullable|max:10000'),
                    self::f('signs', 'Common signs', 'textarea', 'nullable|max:3000', help: 'One per line.'),
                    self::f('problems', 'Problems it causes', 'textarea', 'nullable|max:3000', help: 'One per line.'),
                    self::f('process', 'Process', 'textarea', 'nullable|max:3000', help: 'One per line.'),
                    self::f('benefits', 'Benefits', 'textarea', 'nullable|max:3000', help: 'One per line.'),
                    self::f('image', 'Image', 'image', 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192'),
                    self::f('image_alt', 'Image description (alt text)', 'text', 'nullable|max:200'),
                    self::f('related', 'Related services', 'multi', 'nullable|array', fn () => Service::with('category')->when($record, fn ($q) => $q->where('category_id', $record->category_id)->whereKeyNot($record->id))->get()->mapWithKeys(fn ($s) => [$s->id => $s->category->name.': '.$s->name])->all()),
                    $published, self::f('is_featured', 'Featured (listed first)', 'checkbox'), $sort, ...$seo,
                ],
            ],
            'categories' => [
                'model' => Category::class, 'title' => 'name', 'columns' => ['name' => 'Name', 'subdomain' => 'Subdomain'],
                'toggles' => ['is_published' => 'Published'], 'sortable' => true,
                'fields' => [
                    self::f('name', 'Name', 'text', 'required|max:120'),
                    $slug('categories'),
                    self::f('subdomain', 'Subdomain', 'text', ['required', 'regex:/^[a-z0-9-]{2,40}$/', 'not_in:www,admin,mail', Rule::unique('categories')->ignore($record?->id)], help: 'The site address, e.g. "pestcontrol". DNS must point to this server.'),
                    self::f('accent', 'Colour', 'select', 'required|in:pest,drain,stairlift,wetroom', ['pest' => 'Lemon yellow', 'drain' => 'Green', 'stairlift' => 'Blue', 'wetroom' => 'Teal']),
                    self::f('image', 'Hero image', 'image', 'nullable|image|mimes:jpg,jpeg,png,webp|max:8192'),
                    self::f('content.h1', 'Page heading (H1)', 'text', 'required|max:120'),
                    self::f('content.headline', 'Headline', 'text', 'required|max:160', help: 'The large headline under the page heading.'),
                    self::f('content.subheading', 'Subheading', 'text', 'required|max:300'),
                    self::f('content.intro', 'Introduction', 'textarea', 'nullable|max:1000', help: 'Optional line above the job cards.'),
                    self::f('content.quote_label', 'Button label', 'text', 'required|max:60'),
                    self::f('content.card_text', 'Home card text', 'textarea', 'nullable|max:300'),
                    self::f('content.card_list', 'Home card list', 'textarea', 'nullable|max:300'),
                    self::f('content.points', 'Three key points', 'pairs', 'nullable', help: 'One per line: Title | Text'),
                    self::f('content.why', 'Why choose us', 'pairs', 'nullable', help: 'One per line: Title | Text'),
                    self::f('content.form_heading', 'Form heading', 'text', 'required|max:120'),
                    self::f('content.services_heading', 'Jobs heading', 'text', 'required|max:120'),
                    self::f('content.cards', 'Job cards', 'pairs', 'nullable', help: 'One per line: Title | Text'),
                    self::f('content.also', 'Line under job cards', 'text', 'nullable|max:300'),
                    self::f('content.steps', 'How it works', 'pairs', 'nullable', help: 'One per line: Title | Text'),
                    self::f('content.price_heading', 'Price section heading', 'text', 'nullable|max:120', help: 'Leave blank to hide the section.'),
                    self::f('content.price_text', 'Price section text', 'textarea', 'nullable|max:2000'),
                    self::f('content.final_heading', 'Closing heading', 'text', 'required|max:120'),
                    self::f('content.final_text', 'Closing text', 'textarea', 'nullable|max:500'),
                    self::f('content.cross_text', 'Cross-sell line', 'text', 'nullable|max:80'),
                    self::f('form.intro', 'Form introduction', 'text', 'nullable|max:200'),
                    self::f('form.problem_label', 'First question', 'text', 'required|max:120'),
                    self::f('form.problems', 'Answers to the first question', 'lines', 'required', help: 'One per line.'),
                    self::f('form.property_types', 'Property types', 'lines', 'required', help: 'One per line.'),
                    self::f('form.urgencies', 'Urgency choices', 'lines', 'required', help: 'One per line.'),
                    self::f('form.questions', 'Extra questions', 'questions', 'nullable', help: 'One per line: key | Question | chips, select or text | required or optional | Option; Option'),
                    self::f('form.safety_note', 'Safety note', 'text', 'nullable|max:300'),
                    self::f('form.consent', 'Consent wording', 'textarea', 'required|max:600', help: 'If you change this, ask a developer to raise the consent version. Each enquiry keeps the wording it agreed to.'),
                    $published, $sort, ...$seo,
                ],
            ],
            'areas' => [
                'model' => Area::class, 'title' => 'name', 'columns' => ['name' => 'Name', 'category.name' => 'Site (blank = main)'],
                'toggles' => ['is_published' => 'Published'], 'sortable' => true,
                'fields' => [
                    self::f('category_id', 'Site', 'select', 'nullable|exists:categories,id', $categories, 'Leave blank for the main site.'),
                    self::f('name', 'Area name', 'text', 'required|max:80'),
                    $slug('areas', 'category_id'),
                    self::f('county', 'County', 'text', 'nullable|max:40'),
                    self::f('intro', 'Introduction', 'textarea', 'required|max:600'),
                    self::f('body', 'Local detail', 'textarea', 'nullable|max:8000', help: 'Only publish areas you really serve, with text specific to that place.'),
                    $published, $sort, ...$seo,
                ],
            ],
            'pages' => [
                'model' => Page::class, 'title' => 'title', 'columns' => ['title' => 'Title', 'slug' => 'Page'], 'toggles' => ['is_published' => 'Published'],
                'locked' => true, // pages are tied to fixed addresses
                'fields' => [
                    self::f('title', 'Title', 'text', 'required|max:120'),
                    self::f('body', 'Text', 'textarea', 'nullable|max:60000', help: 'Markdown: ## heading, - list item.'),
                    $published, ...$seo,
                ],
            ],
            'faqs' => [
                'model' => Faq::class, 'title' => 'question', 'columns' => ['question' => 'Question', 'category.name' => 'Site (blank = main)'],
                'toggles' => ['is_published' => 'Published'], 'sortable' => 'category_id',
                'fields' => [
                    self::f('category_id', 'Site', 'select', 'nullable|exists:categories,id', $categories),
                    self::f('service_id', 'Only on this service page', 'select', 'nullable|exists:services,id', fn () => Service::orderBy('name')->pluck('name', 'id')->all()),
                    self::f('question', 'Question', 'text', 'required|max:250'),
                    self::f('answer', 'Answer', 'textarea', 'required|max:3000'),
                    $published, $sort,
                ],
            ],
            'testimonials' => [
                'model' => Testimonial::class, 'title' => 'name', 'columns' => ['name' => 'Name', 'category.name' => 'Service'],
                'toggles' => ['is_published' => 'Published'], 'sortable' => true,
                'fields' => [
                    self::f('category_id', 'Service', 'select', 'nullable|exists:categories,id', $categories),
                    self::f('name', 'Customer name', 'text', 'required|max:80'),
                    self::f('location', 'Location', 'text', 'nullable|max:80'),
                    self::f('quote', 'Review', 'textarea', 'required|max:1500'),
                    self::f('source', 'Where this review came from', 'text', 'required|max:200', help: 'Only publish genuine reviews that you can prove, with permission.'),
                    $published, $sort,
                ],
            ],
            'companies' => [
                'model' => Company::class, 'title' => 'name', 'columns' => ['name' => 'Company', 'email' => 'Email', 'counties' => 'Counties'],
                'toggles' => ['is_active' => 'Active'],
                'fields' => [
                    self::f('name', 'Company name', 'text', 'required|max:120'),
                    self::f('contact_name', 'Contact person', 'text', 'nullable|max:80'),
                    self::f('email', 'Email for leads', 'email', 'required|email|max:150'),
                    self::f('phone', 'Phone', 'text', 'nullable|max:30'),
                    self::f('categories', 'Services they offer', 'multi', 'required|array', $categories),
                    self::f('counties', 'Counties covered', 'text', 'nullable|max:500'),
                    self::f('checked_on', 'Date checked', 'date', 'nullable|date', help: 'Record when you checked this company.'),
                    self::f('notes', 'Notes (insurance, permits)', 'textarea', 'nullable|max:3000'),
                    self::f('is_active', 'Active', 'checkbox'),
                ],
            ],
            'users' => [
                'model' => User::class, 'title' => 'name', 'columns' => ['name' => 'Name', 'username' => 'Username', 'email' => 'Email', 'role_label' => 'Role'], 'admin' => true,
                'fields' => [
                    self::f('name', 'Name', 'text', 'required|max:80'),
                    self::f('email', 'Email', 'email', ['required', 'email', 'max:150', Rule::unique('users')->ignore($record?->id)]),
                    self::f('username', 'Username', 'text', ['required', 'regex:/^[A-Za-z0-9._ -]+$/', 'min:3', 'max:40', Rule::unique('users')->ignore($record?->id)], help: 'Letters, numbers, spaces, dots, dashes and underscores. Can be used instead of the email address to sign in.'),
                    self::f('role', 'Role', 'select', 'required|in:admin,editor,contributor', User::ROLES, 'Administrator: everything, including settings and users. Editor: enquiries plus website content (services, pages, FAQs, companies, media). Contributor: enquiries only (view, change status, add notes, send to companies).'),
                    self::f('password', 'Password', 'password', [$record?->id ? 'nullable' : 'required', 'min:10', 'max:100'], help: $record?->id ? 'Leave blank to keep the current password.' : 'At least 10 characters.'),
                    self::f('is_active', 'Can sign in', 'checkbox'),
                ],
            ],
            default => abort(404),
        };
    }

    private static function f(string $name, string $label, string $type, $rules = 'nullable', $options = null, ?string $help = null): array
    {
        return compact('name', 'label', 'type', 'rules', 'options', 'help');
    }
}
