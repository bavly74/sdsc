<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAvailabilityBatchPivotTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('availability_batch_pivot', function (Blueprint $table) {
            $table->id();
            $table->foreignId('availability_id')->constrained('availabilities')->cascadeOnDelete() ;
            $table->foreignId('availability_batch_id')->constrained('availability_batches')->cascadeOnDelete() ;
            $table->boolean('is_active')->default(1) ;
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
        Schema::dropIfExists('availability_batch_pivot');
    }
}
