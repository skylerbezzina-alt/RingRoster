
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('boxer_id')->constrained('boxers')->cascadeOnDelete();
            $table->string('opponent', 100);
            $table->date('bout_date');
            $table->string('result', 20);
            $table->unsignedTinyInteger('rounds');
            $table->string('venue', 120)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bouts');
    }
};
