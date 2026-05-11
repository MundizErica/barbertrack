<?php
 
namespace App\Http\Controllers;
 
use App\Models\Reservation;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
 
class ReservationController extends Controller
{
    // Public booking form
    public function bookingForm()
    {
        $price          = Setting::get('haircut_price',  50);
        $operatingDays  = Setting::get('operating_days', 'Mon - Sat');
        return view('reservations.book', compact('price', 'operatingDays'));
    }
 
    // Handle booking form submission
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'phone'         => 'nullable|string|max:20',
            'reserved_date' => 'required|date|after_or_equal:today',
            'reserved_time' => 'required',
            'notes'         => 'nullable|string|max:200',
        ]);
 
        try {
            Reservation::create([
                'customer_name' => $request->customer_name,
                'phone'         => $request->phone,
                'reserved_date' => $request->reserved_date,
                'reserved_time' => $request->reserved_time,
                'notes'         => $request->notes,
                'status'        => 'pending',
            ]);
 
            return back()->with('booked', true);
 
        } catch (\Illuminate\Database\QueryException $e) {
            // Trigger 2 fired — time slot already taken
            return back()->withInput()->withErrors([
                'reserved_time' => 'This time slot is already taken. Please choose another time.',
            ]);
        }
    }
 
    // Admin: confirm a reservation
    public function confirm($id)
    {
        Reservation::findOrFail($id)->update(['status' => 'confirmed']);
        return back()->with('success', 'Reservation confirmed.');
    }
 
    // Admin: mark as done
    // FIX: We removed Haircut::create() from here because
    // the SQL Trigger (auto_log_haircut_on_done) already
    // handles inserting into the haircuts table automatically.
    // Having both caused the double-log bug.
    public function done($id)
    {
        // TRANSACTION: ensures the status update and trigger-fired
        // haircut insert either both succeed or both roll back.
        DB::transaction(function () use ($id, &$reservation) {
            $reservation = Reservation::findOrFail($id);
            $reservation->update(['status' => 'done']);
            // The SQL trigger auto_log_haircut_on_done
            // fires here automatically — no manual Haircut::create needed.
        });
 
        return back()->with('success', $reservation->customer_name . ' marked as done and logged.');
    }
 
    // Admin: cancel a reservation
    public function cancel($id)
    {
        Reservation::findOrFail($id)->update(['status' => 'cancelled']);
        return back()->with('success', 'Reservation cancelled.');
    }
 
    // Admin: delete a reservation
    public function destroy($id)
    {
        Reservation::findOrFail($id)->delete();
        return back()->with('success', 'Reservation deleted.');
    }
}