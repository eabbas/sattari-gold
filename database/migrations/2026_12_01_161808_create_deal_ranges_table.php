<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('deal_ranges', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('buyIsActive');
            $table->tinyInteger('sellIsActive');
            $table->integer('minBuyAmount')->nullable();
            $table->integer('maxBuyAmount')->nullable();
            $table->integer('minSellAmount')->nullable();
            $table->integer('maxSellAmount')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deal_ranges');
    }
};
