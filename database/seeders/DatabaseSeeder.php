<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
 public function run():void {
  // Establece una clave inicial conocida para el administrador existente del SQL original.
  DB::table('usuarios')->where('usuario','admin')->update(['password'=>Hash::make('Admin12345')]);
 }
}
