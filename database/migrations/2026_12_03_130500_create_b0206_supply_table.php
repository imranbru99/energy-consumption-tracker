<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0206_supply', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->unsignedInteger('pack_qty')->default(0);
            $table->date('next_delivery')->nullable();
            $table->boolean('preferred')->default(false);
            $table->string('contact_name');
            $table->string('currency_code');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0206_supply');
    }
};
