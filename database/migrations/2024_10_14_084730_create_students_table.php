<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('birth_date')->nullable();
            $table->string('national_id', 14)->unique();
            $table->string('gender');
            $table->string('high_school_type')->nullable() ;
            $table->string('university_code')->nullable() ;
            $table->foreignId('faculty_id')->references('id')->on('faculties');
            $table->foreignId('department_id')->nullable()->references('id')->on('departments');
            $table->string('phone');
            $table->string('password');
            $table->longText('disability_type');

            $table->string('level')->nullable();
            $table->string('email')->nullable();
            $table->string('parent_phone')->nullable();
            $table->text('disability_description')->nullable();
            $table->integer('iq')->nullable();
            $table->string('availability_services')->nullable();
            $table->string('follows_in_center')->nullable() ;
            $table->string('high_school_degree')->nullable() ;

            $table->string('national_id_image')->nullable() ;
            $table->string('service_image')->nullable() ;
            $table->string('medical_report_image')->nullable() ;
            $table->string('psychological_report_image')->nullable() ;
            $table->string('iq_test_image')->nullable() ;

            $table->boolean('use_wheelchair')->default(0) ; //if disability_type = اعاقة حركيه
            $table->string('wheelchair_type')->nullable() ; //if use_wheelchair = 1
            $table->json('use_device')->nullable() ; // if disabilty_type = اعاقة حركيه or  اعاقة سمعية
            $table->boolean('use_white_stick')->default(0) ;// if disabilty_type = اعاقة بصريه
 

            $table->boolean('is_approved')->default(0) ;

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
        Schema::dropIfExists('students');
    }
}
