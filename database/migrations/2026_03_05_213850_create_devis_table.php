<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('devis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises') ; 
            $table->string('immatriculation')->nullable(); // year = 2026 order =  001   -> DEV-2026-001 
            $table->integer('year')->nullable();
            $table->integer('order')->nullable();
            $table->enum('status',['draft','sent','accepted' , 'rejected'])->default('draft');
            $table->date('date_envoi')->nullable();
            $table->date('date_expiration')->nullable();
            $table->integer('total_ht')->nullable();
            $table->integer('tva')->default(0);
            $table->integer('total_ttc')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('devis');
    }
};
