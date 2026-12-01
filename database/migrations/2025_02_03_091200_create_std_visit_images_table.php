<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStdVisitImagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('std_visit_images', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('visit_id')->references('id')->on('std_visits')->onDelete('cascade');
            $table->foreignId('student_transformation_id')->references('id')->on('std_center_transformations')->onDelete('cascade');
            $table->string('image');    
            $table->integer('type'); //1 rays  2 analysis 3 report 4 Prescription 5 others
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
        Schema::dropIfExists('std_visit_images');
    }
}
