<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('vehicle_no')->nullable();
        $table->string('registration_no')->nullable();
        $table->string('phone_number')->nullable();
        $table->string('helper_phone')->nullable();
        $table->string('helper_email')->nullable();
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn([
            'vehicle_no',
            'registration_no',
            'phone_number',
            'helper_phone',
            'helper_email',
        ]);
    });
}

};
