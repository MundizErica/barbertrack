<?php
 
namespace App\Http\Controllers;
 
use App\Models\Haircut;
use App\Models\Reservation;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
 
class HaircutController extends Controller
{
    public function index()
    {
        $today  = Carbon::today();
        $monday = Carbon::now()->startOfWeek(Carbon::MONDAY);
 
        // Today's entries
        $todayEntries = Haircut::whereDate('created_at', $today)
                               ->latest()->get();
 
        // Weekly day breakdown
        $weekDays = [];
        for ($i = 0; $i < 6; $i++) {
            $day   = $monday->copy()->addDays($i);
            $count = Haircut::whereDate('created_at', $day)->count();
            $weekDays[] = [
                'label'   => $day->format('D, M j'),
                'count'   => $count,
                'earned'  => Haircut::whereDate('created_at', $day)->sum('price'),
                'isToday' => $day->isToday(),
            ];
        }
 
        $weekTotal = Haircut::whereBetween('created_at', [
            $monday,
            $monday->copy()->addDays(6)->endOfDay()
        ])->count();
 
        // Reservations
        $reservations = Reservation::whereIn('status', ['pending', 'confirmed'])
            ->orderBy('reserved_date')
            ->orderBy('reserved_time')
            ->get();
 
        $todayReservations = Reservation::whereDate('reserved_date', $today)
            ->whereNotIn('status', ['cancelled'])
            ->orderBy('reserved_time')
            ->get();
 
        // All settings
        $settings = [
            'haircut_price'      => Setting::get('haircut_price',      50),
            'operating_days'     => Setting::get('operating_days',     'Mon - Sat'),
            'weekly_target'      => Setting::get('weekly_target',      '60-80 heads'),
            'min_weekly_revenue' => Setting::get('min_weekly_revenue', 3000),
            'max_weekly_revenue' => Setting::get('max_weekly_revenue', 4000),
            'payment_mode'       => Setting::get('payment_mode',       'Cash only'),
        ];
 
        $haircutPrice = $settings['haircut_price'];
 
        // STORED PROCEDURE 1: Daily summary
        $dailySummary = DB::select('CALL get_daily_summary(?)', [
            $today->toDateString()
        ]);
        $dailySummary = $dailySummary[0] ?? null;
 
        // STORED PROCEDURE 2: Weekly summary
        $weeklySummary = DB::select('CALL get_weekly_summary(?)', [
            $monday->toDateString()
        ]);
 
        // STORED PROCEDURE 3: Auto-cancel expired reservations
        DB::select('CALL cancel_expired_reservations()');
 
        // Overall all-time summary
        $overallTotal       = Haircut::count();
        $overallEarned      = Haircut::sum('price');
        $overallThisMonth   = Haircut::whereMonth('created_at', now()->month)
                                     ->whereYear('created_at',  now()->year)
                                     ->count();
        $overallMonthEarned = Haircut::whereMonth('created_at', now()->month)
                                     ->whereYear('created_at',  now()->year)
                                     ->sum('price');
 
        return view('haircuts.index', compact(
            'todayEntries', 'weekDays', 'weekTotal',
            'reservations', 'todayReservations',
            'haircutPrice', 'settings',
            'dailySummary', 'weeklySummary',
            'overallTotal', 'overallEarned',
            'overallThisMonth', 'overallMonthEarned'
        ));
    }
 
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'nullable|string|max:255',
        ]);
 
        $price = Setting::get('haircut_price', 50);
 
        Haircut::create([
            'customer_name' => $request->customer_name,
            'price'         => $price,
        ]);
 
        return back()->with('success', 'Haircut logged!');
    }
 
    public function destroy($id)
    {
        Haircut::findOrFail($id)->delete();
        return back()->with('success', 'Entry removed.');
    }
 
    public function resetDay()
    {
        Haircut::whereDate('created_at', Carbon::today())->delete();
        return back()->with('success', "Today's log cleared.");
    }
 
    public function resetAll()
    {
        Haircut::truncate();
        return back()->with('success', 'All data reset.');
    }
 
    // Update ALL settings using a DB transaction
    public function updateSettings(Request $request)
    {
        $request->validate([
            'haircut_price'      => 'required|integer|min:1|max:9999',
            'operating_days'     => 'required|string|max:100',
            'weekly_target'      => 'required|string|max:100',
            'min_weekly_revenue' => 'required|integer|min:0',
            'max_weekly_revenue' => 'required|integer|min:0',
            'payment_mode'       => 'required|string|max:100',
        ]);
 
        // TRANSACTION: all settings save together or not at all
        DB::transaction(function () use ($request) {
            Setting::set('haircut_price',      $request->haircut_price);
            Setting::set('operating_days',     $request->operating_days);
            Setting::set('weekly_target',      $request->weekly_target);
            Setting::set('min_weekly_revenue', $request->min_weekly_revenue);
            Setting::set('max_weekly_revenue', $request->max_weekly_revenue);
            Setting::set('payment_mode',       $request->payment_mode);
        });
 
        return back()->with('success', 'Settings updated successfully!');
    }
}