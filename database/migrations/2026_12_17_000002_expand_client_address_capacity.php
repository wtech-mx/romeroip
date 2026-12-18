<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up() {
  if(DB::getDriverName()==='mysql') {
   DB::statement('ALTER TABLE clients MODIFY email VARCHAR(255) NULL');
   DB::statement('ALTER TABLE adress_clients MODIFY address LONGTEXT NULL, MODIFY billing_address LONGTEXT NULL');
  }
 }
 public function down() { /* Retain capacity and optional values to prevent truncating saved information. */ }
};
