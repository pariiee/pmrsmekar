<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGalleriesTable extends Migration
{
    public function up()
    {
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->enum('category', ['prestasi','event','rutin','dokumentasi']);
            $table->string('title');
            $table->string('short_desc')->nullable();
            $table->string('image')->nullable(); // path ke storage
            $table->json('details')->nullable(); // field khusus per kategori
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('galleries');
    }
}
