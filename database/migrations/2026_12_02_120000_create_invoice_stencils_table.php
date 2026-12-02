<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoice_stencils', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('default_note')->nullable();
            $table->boolean('taxed')->default(false);
            $table->string('currency');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_stencils');
    }
};
