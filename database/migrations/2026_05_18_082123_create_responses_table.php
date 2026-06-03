<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('responses', function (Blueprint $table) {

            $table->id();

            $table->string('name');

            $table->string('email')->nullable();

            $table->enum('type', [
                'food',
                'drink',
                'new_menu'
            ]);

            $table->string('menu_name')->nullable();

            $table->text('message');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('responses');
    }
};