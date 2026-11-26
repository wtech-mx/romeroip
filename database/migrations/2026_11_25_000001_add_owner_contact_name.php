<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up() { Schema::table('holder', function (Blueprint $table) { $table->string('contact_name')->nullable(); }); }
    public function down() { Schema::table('holder', function (Blueprint $table) { $table->dropColumn('contact_name'); }); }
};
