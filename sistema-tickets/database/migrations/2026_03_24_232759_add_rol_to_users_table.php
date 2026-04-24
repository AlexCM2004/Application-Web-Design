<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void
 {
 Schema::table('users', function (Blueprint $table) {
 $table->enum('rol', ['admin', 'gerente', 'usuario']) # Define que el campo solo acepta los valores: admin, gerente, usuario.
 ->default('usuario') # Si no se especifica rol, el nuevo registro será de tipo usuario.
 ->after('email'); # Ubica la columna visualmente después del campo email.
 });
 }
 public function down(): void
 {
 Schema::table('users', function (Blueprint $table) {
 $table->dropColumn('rol');
 });
 }
};