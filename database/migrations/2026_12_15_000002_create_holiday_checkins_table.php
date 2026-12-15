<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('holiday_checkins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('holiday_window_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('di_asrama'); // di_asrama, berangkat, pending, sudah_sampai
            $table->timestamp('departed_at')->nullable();
            $table->string('arrival_photo')->nullable();
            $table->string('arrival_location')->nullable();
            $table->timestamp('arrived_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('admin_note')->nullable();
            $table->timestamps();

            $table->unique(['holiday_window_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('holiday_checkins');
    }
};
