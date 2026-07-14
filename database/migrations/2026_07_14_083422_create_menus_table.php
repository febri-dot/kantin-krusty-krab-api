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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('menu_code')->unique();
            $table->string('menu_name');
            $table->enum('category', ['food', 'beverage']);
            $table->string('image');
            $table->mediumInteger('price')->unsigned();
            $table->unsignedSmallInteger('stock');
            $table->unsignedSmallInteger('reserved_stock');
            $table->boolean('daily_reset_stock')->default(true);
            $table->string('canteen_code');
            $table->foreign('canteen_code')->references('canteen_code')->on('canteens');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
