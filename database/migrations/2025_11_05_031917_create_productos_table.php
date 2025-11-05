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
        Schema::create('tbl_productos', function (Blueprint $table) {
            $table->id('iid');
            $table->string('txtnombre');
            $table->string('txtfoto')->nullable();
            $table->decimal('dprecio', 10,2);
            $table->integer('istock')->default(1);
            $table->boolean('bactivo')->default(true);
            $table->unsignedBigInteger('iidcategoria');
            $table->foreign('iidcategoria')->references('iid')->on('tbl_categorias')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_productos');
    }
};
