
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timetables', function (Blueprint $table) {
            $table->id();

            $table->foreignId('allocation_id')
                ->constrained('teacher_subject_allocations')
                ->cascadeOnDelete();

            $table->string('day');
            $table->string('start_time');
            $table->string('end_time');
            $table->string('room');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timetables');
    }
};
