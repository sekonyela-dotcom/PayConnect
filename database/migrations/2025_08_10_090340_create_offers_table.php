<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');           
            $table->string('location');                    
            $table->string('company_logo')->nullable()->change();  
            $table->string('phone_number');              
            $table->string('website_url')->nullable();    
            $table->string('title');                       
            $table->text('description');                   
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};

