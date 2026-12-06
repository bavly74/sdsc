<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAvailabilityBatchRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('availability_batch_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students') ;
            $table->foreignId('availability_batch_id')->constrained('availability_batches') ;
            $table->foreignId('availability_id')->constrained('availabilities') ;
            $table->string('day') ;
            $table->string('time') ;
            $table->boolean('had_availability_before') ;
            
            $table->foreignId('prev_availability_id')->nullable()->constrained('availabilities') ; // if had_availability_before == 1
            $table->string('prev_day')->nullable() ; // if had_availability_before == 1
            $table->string('organization')->nullable() ; // if had_availability_before == 1
            $table->boolean('was_useful')->nullable() ;    // if had_availability_before == 1
            $table->longText('comments')->nullable() ;
 
            $table->string('request_status')->nullable() ;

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
        Schema::dropIfExists('availability_batch_requests');
    }
}
