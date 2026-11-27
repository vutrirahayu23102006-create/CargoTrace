
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delay_rules', function (Blueprint $table) {
            $table->id();

            $table->decimal('low_max_hours', 8, 2)->default(6);
            $table->decimal('medium_max_hours', 8, 2)->default(24);

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delay_rules');
    }
};
