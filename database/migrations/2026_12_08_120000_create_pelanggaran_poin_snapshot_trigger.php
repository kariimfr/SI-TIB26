<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            DB::unprepared(<<<'SQL'
                CREATE TRIGGER pelanggaran_snapshot_poin_setelah_disetujui
                AFTER UPDATE OF status ON pelanggaran
                WHEN NEW.status = 'disetujui' AND OLD.status <> 'disetujui'
                BEGIN
                    UPDATE pelanggaran
                    SET poin_diberikan = (
                        SELECT poin FROM jenis_pelanggaran WHERE id = NEW.jenis_pelanggaran_id
                    )
                    WHERE id = NEW.id;
                END;
            SQL);

            return;
        }

        if ($driver === 'mysql') {
            DB::unprepared(<<<'SQL'
                CREATE TRIGGER pelanggaran_snapshot_poin_setelah_disetujui
                BEFORE UPDATE ON pelanggaran
                FOR EACH ROW
                BEGIN
                    IF NEW.status = 'disetujui' AND OLD.status <> 'disetujui' THEN
                        SET NEW.poin_diberikan = (
                            SELECT poin FROM jenis_pelanggaran WHERE id = NEW.jenis_pelanggaran_id
                        );
                    END IF;
                END
            SQL);
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            DB::unprepared('DROP TRIGGER IF EXISTS pelanggaran_snapshot_poin_setelah_disetujui');
        } elseif (DB::getDriverName() === 'mysql') {
            DB::unprepared('DROP TRIGGER IF EXISTS pelanggaran_snapshot_poin_setelah_disetujui');
        }
    }
};
