<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('short_description')->nullable()->after('slug');
            $table->date('project_date')->nullable()->after('status');
            $table->boolean('is_featured')->default(false)->after('project_date');
            $table->string('repository_url')->nullable()->after('project_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn([
                'short_description',
                'project_date',
                'is_featured',
                'repository_url',
            ]);
        });
    }
};
