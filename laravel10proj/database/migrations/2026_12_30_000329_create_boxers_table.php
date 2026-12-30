
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boxers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gym_id')->constrained('gyms')->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('nickname', 100)->nullable();
            $table->string('weight_class', 30);
            $table->string('stance', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boxers');
    }
};
