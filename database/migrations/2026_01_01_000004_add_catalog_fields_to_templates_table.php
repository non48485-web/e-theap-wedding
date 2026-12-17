<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('templates', function (Blueprint $table) {
            $table->string('category', 40)->default('wedding')->index()->after('slug');
            $table->string('badge', 40)->nullable()->after('price');
            $table->string('accent_color', 20)->nullable()->after('badge');
            $table->string('description_km')->nullable()->after('preview_image');
            $table->string('description_en')->nullable()->after('description_km');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('templates', function (Blueprint $table) {
            $table->dropIndex(['category']);
            $table->dropColumn([
                'category',
                'badge',
                'accent_color',
                'description_km',
                'description_en',
            ]);
        });
    }
};
