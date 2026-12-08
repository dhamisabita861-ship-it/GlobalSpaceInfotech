<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('feedback', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('message');
            $table->string('status')->default('pending');
            $table->timestamps();

            $table->index('status');
            $table->index('rating');
        });
    }

    public function down()
    {
        Schema::dropIfExists('feedback');
    }
};
