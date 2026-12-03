<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0206_diary', function (Blueprint $table) {
            $table->id();
            $table->string('owner_name');
            $table->text('entry_body')->nullable();
            $table->decimal('cost_impact', 12, 2)->default(0);
            $table->boolean('public_flag')->default(false);
            $table->text('diary_note')->nullable();
            $table->date('happened_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0206_diary');
    }
};
