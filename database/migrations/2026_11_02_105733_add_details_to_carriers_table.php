<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carriers', function (Blueprint $table) {
            $table->string('name');
            $table->string('code')->nullable()->unique();
            $table->string('contact_email')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->string('country')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('carriers', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->dropColumn([
                'name',
                'code',
                'contact_email',
                'phone',
                'website',
                'country',
            ]);
        });
    }
};
