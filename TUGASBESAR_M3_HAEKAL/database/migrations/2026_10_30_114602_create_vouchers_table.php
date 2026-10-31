
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->enum('jenis_diskon', ['Persen', 'Nominal']);
            $table->decimal('nilai_diskon', 12, 2);
            $table->decimal('minimal_belanja', 12, 2)->default(0);
            $table->integer('kuota');
            $table->date('tanggal_mulai');
            $table->date('tanggal_berakhir');
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->text('syarat')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
