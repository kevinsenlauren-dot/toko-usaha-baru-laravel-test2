
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus Foreign Key lama
        DB::statement("
            ALTER TABLE barang_masuk
            DROP FOREIGN KEY barang_masuk_ibfk_1
        ");

        // Izinkan id_distributor bernilai NULL
        DB::statement("
            ALTER TABLE barang_masuk
            MODIFY id_distributor INT(11) NULL DEFAULT NULL
        ");

        // Buat Foreign Key baru dengan ON DELETE SET NULL
        DB::statement("
            ALTER TABLE barang_masuk
            ADD CONSTRAINT barang_masuk_ibfk_1
            FOREIGN KEY (id_distributor)
            REFERENCES distributor(id_distributor)
            ON DELETE SET NULL
        ");
    }

    public function down(): void
    {
        // Pastikan tidak ada riwayat tanpa distributor
        if (DB::table('barang_masuk')
            ->whereNull('id_distributor')
            ->exists()) {
            throw new RuntimeException(
                'Rollback tidak dapat dilakukan karena terdapat riwayat barang masuk tanpa distributor.'
            );
        }

        // Hapus Foreign Key baru
        DB::statement("
            ALTER TABLE barang_masuk
            DROP FOREIGN KEY barang_masuk_ibfk_1
        ");

        // Kembalikan kolom menjadi NOT NULL
        DB::statement("
            ALTER TABLE barang_masuk
            MODIFY id_distributor INT(11) NOT NULL
        ");

        // Kembalikan Foreign Key lama
        DB::statement("
            ALTER TABLE barang_masuk
            ADD CONSTRAINT barang_masuk_ibfk_1
            FOREIGN KEY (id_distributor)
            REFERENCES distributor(id_distributor)
        ");
    }
};
