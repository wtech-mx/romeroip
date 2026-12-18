<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up() {
  Schema::table('clients', function(Blueprint $t) {
   $t->string('client_type')->default('Company'); $t->string('sex')->nullable(); $t->date('date_of_birth')->nullable(); $t->string('place_of_birth')->nullable(); $t->string('curp',30)->nullable();
  });
  Schema::table('phone_clients', function(Blueprint $t) { $t->string('telephone_secondary',60)->nullable(); $t->string('mobile',60)->nullable(); $t->timestamp('removed_at')->nullable(); });
  Schema::table('contact_clients', function(Blueprint $t) { $t->string('telephone',60)->nullable(); $t->string('mobile',60)->nullable(); $t->string('fax',60)->nullable(); $t->timestamp('removed_at')->nullable(); });
  Schema::table('adress_clients', function(Blueprint $t) { $t->timestamp('removed_at')->nullable(); });
  Schema::table('users', function(Blueprint $t) { $t->string('appearance_theme')->default('light'); $t->string('wallpaper_path')->nullable(); $t->unsignedTinyInteger('wallpaper_intensity')->default(100); $t->unsignedTinyInteger('wallpaper_blur')->default(0); });
 }
 public function down() {
  Schema::table('clients', fn(Blueprint $t) => $t->dropColumn(['client_type','sex','date_of_birth','place_of_birth','curp']));
  Schema::table('phone_clients', fn(Blueprint $t) => $t->dropColumn(['telephone_secondary','mobile','removed_at']));
  Schema::table('contact_clients', fn(Blueprint $t) => $t->dropColumn(['telephone','mobile','fax','removed_at']));
  Schema::table('adress_clients', fn(Blueprint $t) => $t->dropColumn('removed_at'));
  Schema::table('users', fn(Blueprint $t) => $t->dropColumn(['appearance_theme','wallpaper_path','wallpaper_intensity','wallpaper_blur']));
 }
};
