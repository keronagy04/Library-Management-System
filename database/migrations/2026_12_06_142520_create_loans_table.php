<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            $table->foreignId('book_copy_id')
                ->constrained('book_copies')
                ->restrictOnDelete();

            $table->foreignId('handled_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->dateTime('borrowed_at');
            $table->dateTime('due_at');
            $table->dateTime('returned_at')->nullable();

            $table->enum('status', [
                'borrowed',
                'returned',
            ])->default('borrowed');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['book_copy_id', 'returned_at']);
            $table->index(['student_id', 'returned_at']);
            $table->index(['status', 'due_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
