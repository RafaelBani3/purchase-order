<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('budget', function (Blueprint $table) {
            $table->string('Kode_Budget_Departement')->primary();// Primary Key
            $table->string('Departement');
            $table->decimal('Budget_Amount', 15, 2); // Jumlah anggaran
            $table->decimal('Used_Amount', 15, 2)->default(0); // Anggaran yang telah digunakan
            $table->timestamps();
        });

        Schema::create('datakaryawan', function (Blueprint $table) {
            $table->string('Kode_Karyawan')->primary();
            $table->string('Nama_Karyawan'); 
            $table->string('Email_Karyawan')->unique(); 
            $table->string('Password'); 
            $table->string('Company'); 
            $table->string('Alamat'); 
            $table->string('No_Telepon');
            $table->date('Tanggal_Lahir');
            $table->enum('Jenis_Kelamin', ['Laki-laki', 'Perempuan']); 
            $table->string('Departement'); 

            $table->string('Jabatan');
            $table->date('Tanggal_Masuk');
            $table->enum('Status_Karyawan', ['Aktif', 'Non-Aktif']);
            $table->enum('Role', ['Admin', 'Manager', 'Employee'])->default('Employee'); 

            $table->timestamps(); 

            $table->string('Budget_ID')->nullable();
            $table->foreign('Budget_ID')->references(columns: 'Kode_Budget_Departement')->on('budget')->onDelete('set null');

        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('datakaryawan');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists(table: 'sessions');
    }
};
