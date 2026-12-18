<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('username', 40)->nullable()->unique()->after('name');
        });

        // Everyone gets a username to start with (the part of their email before the @); it can be changed in the admin.
        $taken = [];
        foreach (DB::table('users')->orderBy('id')->get() as $user) {
            $base = substr(preg_replace('/[^a-z0-9._-]/', '', strtolower(strstr($user->email, '@', true) ?: 'user')), 0, 30) ?: 'user';
            $name = $base;
            for ($i = 2; in_array($name, $taken, true); $i++) {
                $name = $base.$i;
            }
            $taken[] = $name;
            DB::table('users')->where('id', $user->id)->update(['username' => $name]);
        }

        // 'staff' becomes 'contributor'.
        DB::table('users')->where('role', 'staff')->update(['role' => 'contributor']);
        Schema::table('users', fn (Blueprint $t) => $t->string('role', 20)->default('contributor')->change());
    }

    public function down(): void
    {
        DB::table('users')->whereIn('role', ['contributor', 'editor'])->update(['role' => 'staff']);
        Schema::table('users', function (Blueprint $t) {
            $t->dropUnique(['username']);
            $t->dropColumn('username');
            $t->string('role', 20)->default('staff')->change();
        });
    }
};
