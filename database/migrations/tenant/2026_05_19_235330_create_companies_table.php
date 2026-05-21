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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('Tdocumento_id')->nullable()->constrained('tdocumentos');
            $table->string('nit', 20)->nullable();
            $table->string('dev', 2)->nullable();
            $table->string('name');
            $table->string('address', 100)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('mobile', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('city', 50)->nullable();
            //  $table->unsignedBigInteger('plan_id')->nullable();
            // $table->foreign('plan_id')->references('id')->on('planes')->onDelete('set null');
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->foreignId('ciudad_id')->nullable()->constrained('ciudades');
            $table->unsignedBigInteger('arl_id')->nullable();
            $table->unsignedBigInteger('caja_id')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
