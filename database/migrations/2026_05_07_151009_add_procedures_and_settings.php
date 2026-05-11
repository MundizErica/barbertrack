<?php
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
 
return new class extends Migration {
 
    public function up(): void
    {
        // ── Add more setting keys ──────────────────────────────
        $defaults = [
            ['key' => 'haircut_price',      'value' => '50'],
            ['key' => 'operating_days',     'value' => 'Mon – Sat'],
            ['key' => 'weekly_target',      'value' => '60–80 heads'],
            ['key' => 'min_weekly_revenue', 'value' => '3000'],
            ['key' => 'max_weekly_revenue', 'value' => '4000'],
            ['key' => 'payment_mode',       'value' => 'Cash only'],
        ];
 
        foreach ($defaults as $s) {
            DB::table('settings')->updateOrInsert(
                ['key' => $s['key']],
                ['value' => $s['value'], 'updated_at' => now(), 'created_at' => now()]
            );
        }
 
        // ── STORED PROCEDURE 1: get_daily_summary ─────────────
        // Returns total customers and total earnings for a given date.
        DB::unprepared('DROP PROCEDURE IF EXISTS get_daily_summary');
        DB::unprepared('
            CREATE PROCEDURE get_daily_summary(IN summary_date DATE)
            BEGIN
                SELECT
                    COUNT(*)        AS total_customers,
                    SUM(price)      AS total_earned,
                    summary_date    AS report_date
                FROM haircuts
                WHERE DATE(created_at) = summary_date;
            END
        ');
 
        // ── STORED PROCEDURE 2: get_weekly_summary ────────────
        // Returns a day-by-day breakdown of customers and earnings
        // for the week starting from a given Monday.
        DB::unprepared('DROP PROCEDURE IF EXISTS get_weekly_summary');
        DB::unprepared('
            CREATE PROCEDURE get_weekly_summary(IN week_start DATE)
            BEGIN
                SELECT
                    DATE(created_at)    AS day,
                    DAYNAME(created_at) AS day_name,
                    COUNT(*)            AS total_customers,
                    SUM(price)          AS total_earned
                FROM haircuts
                WHERE DATE(created_at) BETWEEN week_start
                    AND DATE_ADD(week_start, INTERVAL 5 DAY)
                GROUP BY DATE(created_at), DAYNAME(created_at)
                ORDER BY DATE(created_at);
            END
        ');
 
        // ── STORED PROCEDURE 3: cancel_expired_reservations ───
        // Automatically cancels any pending or confirmed reservations
        // whose reserved_date has already passed.
        DB::unprepared('DROP PROCEDURE IF EXISTS cancel_expired_reservations');
        DB::unprepared('
            CREATE PROCEDURE cancel_expired_reservations()
            BEGIN
                UPDATE reservations
                SET status = \'cancelled\'
                WHERE reserved_date < CURDATE()
                  AND status IN (\'pending\', \'confirmed\');
 
                SELECT ROW_COUNT() AS cancelled_count;
            END
        ');
    }
 
    public function down(): void
    {
        DB::unprepared('DROP PROCEDURE IF EXISTS get_daily_summary');
        DB::unprepared('DROP PROCEDURE IF EXISTS get_weekly_summary');
        DB::unprepared('DROP PROCEDURE IF EXISTS cancel_expired_reservations');
    }
};