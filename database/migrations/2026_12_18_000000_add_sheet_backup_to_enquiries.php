<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('enquiries', function (Blueprint $t) {
            $t->string('sheet_status', 20)->default('disabled')->after('crm_synced_at');
            $t->string('sheet_error', 500)->nullable()->after('sheet_status');
            $t->timestamp('sheet_synced_at')->nullable()->after('sheet_error');
        });
    }

    public function down(): void
    {
        Schema::table('enquiries', fn (Blueprint $t) => $t->dropColumn(['sheet_status', 'sheet_error', 'sheet_synced_at']));
    }
};
