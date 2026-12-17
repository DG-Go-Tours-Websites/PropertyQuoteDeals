<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 20)->default('staff'); // admin | staff
            $t->boolean('is_active')->default(true);
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->string('key')->primary();
            $t->text('value')->nullable();
            $t->timestamps();
        });

        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('subdomain', 63)->unique();
            $t->string('accent', 10)->default('pest'); // design token name: pest | drain
            $t->boolean('is_published')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->string('seo_title')->nullable();
            $t->string('seo_description', 320)->nullable();
            $t->string('image')->nullable();
            $t->json('content')->nullable();   // landing page copy
            $t->json('form')->nullable();      // service-specific enquiry questions
            $t->timestamps();
        });

        Schema::create('services', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('slug');
            $t->string('summary', 500)->nullable();
            $t->text('body')->nullable();
            $t->text('signs')->nullable();     // one per line
            $t->text('problems')->nullable();  // one per line
            $t->text('process')->nullable();   // one per line
            $t->text('benefits')->nullable();  // one per line
            $t->string('image')->nullable();
            $t->string('image_alt')->nullable();
            $t->boolean('is_published')->default(false);
            $t->boolean('is_featured')->default(false);
            $t->unsignedInteger('sort')->default(0);
            $t->string('seo_title')->nullable();
            $t->string('seo_description', 320)->nullable();
            $t->timestamps();
            $t->unique(['category_id', 'slug']);
        });

        Schema::create('related_services', function (Blueprint $t) {
            $t->foreignId('service_id')->constrained()->cascadeOnDelete();
            $t->foreignId('related_id')->constrained('services')->cascadeOnDelete();
            $t->primary(['service_id', 'related_id']);
        });

        Schema::create('faqs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained()->cascadeOnDelete(); // null = main site
            $t->foreignId('service_id')->nullable()->constrained()->cascadeOnDelete();
            $t->string('question');
            $t->text('answer');
            $t->boolean('is_published')->default(true);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('areas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained()->cascadeOnDelete(); // null = main site
            $t->string('name');
            $t->string('slug');
            $t->string('county')->nullable();
            $t->text('intro')->nullable();
            $t->text('body')->nullable();
            $t->boolean('is_published')->default(false);
            $t->unsignedInteger('sort')->default(0);
            $t->string('seo_title')->nullable();
            $t->string('seo_description', 320)->nullable();
            $t->timestamps();
        });

        Schema::create('pages', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('title');
            $t->longText('body')->nullable(); // Markdown
            $t->boolean('is_published')->default(true);
            $t->string('seo_title')->nullable();
            $t->string('seo_description', 320)->nullable();
            $t->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->string('location')->nullable();
            $t->text('quote');
            $t->string('source')->nullable(); // where the genuine review came from
            $t->boolean('is_published')->default(false);
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('companies', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('contact_name')->nullable();
            $t->string('email');
            $t->string('phone')->nullable();
            $t->string('counties', 500)->nullable();
            $t->date('checked_on')->nullable();
            $t->text('notes')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('category_company', function (Blueprint $t) {
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->foreignId('company_id')->constrained()->cascadeOnDelete();
            $t->primary(['category_id', 'company_id']);
        });

        Schema::create('media', function (Blueprint $t) {
            $t->id();
            $t->string('path');
            $t->string('alt')->nullable();
            $t->string('credit')->nullable();
            $t->timestamps();
        });

        Schema::create('enquiries', function (Blueprint $t) {
            $t->id();
            $t->string('reference', 20)->unique();
            $t->foreignId('category_id')->constrained()->restrictOnDelete();
            $t->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $t->string('problem')->nullable();
            $t->string('property_type')->nullable();
            $t->string('urgency')->nullable();
            $t->string('eircode', 10)->nullable();
            $t->string('county')->nullable()->index();
            $t->string('town')->nullable();
            $t->json('answers')->nullable();
            $t->text('details')->nullable();
            $t->string('first_name');
            $t->string('phone', 30);
            $t->string('email')->index();
            $t->string('best_time')->nullable();
            $t->string('status', 30)->default('new')->index();
            $t->string('page_url', 2000)->nullable();
            $t->string('ip', 45)->nullable();
            $t->string('user_agent', 1000)->nullable();
            // Consent evidence
            $t->boolean('consent')->default(false);
            $t->text('consent_text')->nullable();
            $t->string('consent_version', 30)->nullable();
            $t->boolean('marketing_consent')->default(false);
            $t->text('marketing_consent_text')->nullable();
            $t->timestamp('consented_at')->nullable();
            // Attribution
            $t->json('first_touch')->nullable();
            $t->json('last_touch')->nullable();
            // CRM
            $t->string('crm_status', 20)->default('disabled');
            $t->string('crm_contact_id')->nullable();
            $t->string('crm_error', 500)->nullable();
            $t->timestamp('crm_synced_at')->nullable();
            $t->timestamps();
            $t->index('created_at');
        });

        Schema::create('enquiry_files', function (Blueprint $t) {
            $t->id();
            $t->foreignId('enquiry_id')->constrained()->cascadeOnDelete();
            $t->string('path');
            $t->string('name');
            $t->timestamps();
        });

        Schema::create('enquiry_notes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('enquiry_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->text('body');
            $t->timestamps();
        });

        Schema::create('company_enquiry', function (Blueprint $t) {
            $t->foreignId('enquiry_id')->constrained()->cascadeOnDelete();
            $t->foreignId('company_id')->constrained()->cascadeOnDelete();
            $t->foreignId('sent_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('sent_at');
            $t->primary(['enquiry_id', 'company_id']);
        });
    }

    public function down(): void
    {
        foreach (['company_enquiry', 'enquiry_notes', 'enquiry_files', 'enquiries', 'media', 'category_company',
            'companies', 'testimonials', 'pages', 'areas', 'faqs', 'related_services', 'services', 'categories', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'is_active']));
    }
};
