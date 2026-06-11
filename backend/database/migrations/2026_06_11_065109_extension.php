<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('extensions', function (Blueprint $table) {
            $table->string('extension', 255)->nullable();
            $table->text('gimmick_price')->nullable();
            $table->string('group', 255)->nullable();
            $table->json('register')->nullable();
            $table->json('transfer')->nullable();
            $table->json('categories')->nullable();
            $table->json('terms_and_conditions')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('extensions');
    }
};
