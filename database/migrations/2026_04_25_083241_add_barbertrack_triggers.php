<?php
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
 
return new class extends Migration {
 
    public function up(): void
    {
        // ─────────────────────────────────────────────
        // TRIGGER 1: auto_log_haircut_on_done
        // Fires AFTER a reservation row is updated.
        // If the new status is 'done', it automatically
        // inserts a matching row into the haircuts table.
        // ─────────────────────────────────────────────
        DB::unprepared('
            CREATE TRIGGER auto_log_haircut_on_done
            AFTER UPDATE ON reservations
            FOR EACH ROW
            BEGIN
                IF NEW.status = \'done\' AND OLD.status != \'done\' THEN
                    INSERT INTO haircuts (customer_name, price, created_at, updated_at)
                    VALUES (
                        NEW.customer_name,
                        50,
                        NOW(),
                        NOW()
                    );
                END IF;
            END
        ');
 
        // ─────────────────────────────────────────────
        // TRIGGER 2: prevent_duplicate_reservation
        // Fires BEFORE a new reservation is inserted.
        // If another active booking already exists for
        // the same date and time, the insert is blocked
        // and an error message is returned instead.
        // ─────────────────────────────────────────────
        DB::unprepared('
            CREATE TRIGGER prevent_duplicate_reservation
            BEFORE INSERT ON reservations
            FOR EACH ROW
            BEGIN
                DECLARE slot_count INT;
 
                SELECT COUNT(*) INTO slot_count
                FROM reservations
                WHERE reserved_date = NEW.reserved_date
                  AND reserved_time = NEW.reserved_time
                  AND status NOT IN (\'cancelled\', \'done\');
 
                IF slot_count > 0 THEN
                    SIGNAL SQLSTATE \'45000\'
                    SET MESSAGE_TEXT =
                        \'This time slot is already taken. Please choose another time.\';
                END IF;
            END
        ');
    }
 
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS auto_log_haircut_on_done;');
        DB::unprepared('DROP TRIGGER IF EXISTS prevent_duplicate_reservation;');
    }
 
};

