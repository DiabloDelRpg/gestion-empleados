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
    Schema::create('empleados', function (Blueprint $table) {
        $table->increments('idempleado');
        $table->string('nombre');
        $table->string('primer_apellido');
        $table->string('segundo_apellido');
        $table->string('email')->unique();
        $table->integer('idcargo');
        $table->integer('idnivel');
        $table->date('fecha_contratacion');
        $table->string('foto')->nullable();
        $table->timestamps();
        $table->softDeletes();

        $table->foreign('idcargo')->references('idcargo')->on('cargos');
        $table->foreign('idnivel')->references('idnivel')->on('niveles');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
