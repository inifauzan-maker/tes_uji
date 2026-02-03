<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_plans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('team_id');
            $table->unsignedBigInteger('user_id');
            $table->string('title');
            $table->string('platform');
            $table->date('planned_posting_date');
            $table->enum('status', [
                'Ide',
                'Proses Produksi',
                'Review Admin',
                'Siap Posting',
                'Sudah Posting',
            ])->default('Ide');
            $table->text('caption')->nullable();
            $table->string('media_url')->nullable();
            $table->timestamps();

            $table->index(['team_id', 'planned_posting_date']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_plans');
    }
};
