<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('properties', 'property_image')) {
            Schema::table('properties', function (Blueprint $table) {
                $table->dropColumn('property_image');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('properties', 'property_image')) {
            Schema::table('properties', function (Blueprint $table) {
                $table->string('property_image')->default('');
            });
        }
    }
};
