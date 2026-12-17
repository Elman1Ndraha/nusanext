<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('showcase_items', 'read_minutes')) {
            Schema::table('showcase_items', function (Blueprint $table) {
                $table->unsignedSmallInteger('read_minutes')->nullable()->after('technologies');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('showcase_items', 'read_minutes')) {
            Schema::table('showcase_items', function (Blueprint $table) {
                $table->dropColumn('read_minutes');
            });
        }
    }
};
