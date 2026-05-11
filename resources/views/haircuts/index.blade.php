@extends('layouts.app')
@section('content')
 
{{-- TAB BUTTONS --}}
<div class="flex gap-1 mb-6 border-b border-gray-200 overflow-x-auto">
  @foreach (['today','weekly','reservations','summary','settings'] as $tab)
    <button onclick="showTab('{{$tab}}')"
      id="tab-btn-{{$tab}}"
      class="px-4 py-2 text-sm font-medium border-b-2 whitespace-nowrap
             transition-colors duration-150">
      {{ ucfirst($tab) }}
    </button>
  @endforeach
</div>
 
{{-- ===== TODAY TAB ===== --}}
<div id="tab-today">
 
  @php
    $todayCount  = $todayEntries->count();
    $todayEarned = $todayEntries->sum('price');
    $goalPct     = min(100, round(($todayCount / 13) * 100));
  @endphp
 
  <div class="grid grid-cols-3 gap-3 mb-6">
    <div class="bg-gray-100 rounded-xl p-4 text-center">
      <p class="text-xs text-gray-500 mb-1 uppercase tracking-wide">Customers</p>
      <p class="text-2xl font-semibold">{{ $todayCount }}</p>
    </div>
    <div class="bg-gray-100 rounded-xl p-4 text-center">
      <p class="text-xs text-gray-500 mb-1 uppercase tracking-wide">Earned</p>
      <p class="text-2xl font-semibold text-green-600">
        &#8369;{{ number_format($todayEarned) }}
      </p>
    </div>
    <div class="bg-gray-100 rounded-xl p-4 text-center">
      <p class="text-xs text-gray-500 mb-1 uppercase tracking-wide">Goal</p>
      <p class="text-2xl font-semibold">{{ $goalPct }}%</p>
    </div>
  </div>
 
  {{-- Log Form --}}
  <form method="POST" action="{{ route('haircuts.store') }}"
        class="bg-white border border-gray-200 rounded-xl p-4 mb-6">
    @csrf
    <label class="block text-sm text-gray-500 mb-1">Customer name (optional)</label>
    <input name="customer_name" type="text" placeholder="e.g. Juan"
           class="w-full border border-gray-200 rounded-lg px-3 py-2
                  text-sm mb-3 focus:outline-none focus:ring-1 focus:ring-green-400" />
    <button type="submit"
            class="w-full bg-green-600 text-white font-medium py-2
                   rounded-lg hover:bg-green-700 transition">
      + Log Haircut — &#8369;{{ $haircutPrice }}
    </button>
  </form>
 
  {{-- Daily Goal Bar --}}
  <div class="mb-4">
    <div class="flex justify-between text-xs text-gray-400 mb-1">
      <span>Daily target</span>
      <span>{{ $todayCount }} / 13 customers</span>
    </div>
    <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
      <div class="h-full bg-green-500 rounded-full" style="width: {{ $goalPct }}%"></div>
    </div>
  </div>
 
  {{-- Today's Log --}}
  <p class="text-xs text-gray-400 uppercase tracking-wide mb-2">Today's log</p>
  @forelse ($todayEntries as $i => $entry)
    <div class="flex items-center justify-between bg-white border
                border-gray-100 rounded-xl px-4 py-3 mb-2">
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-green-50 text-green-700
                    flex items-center justify-center text-sm font-medium">
          {{ strtoupper(substr($entry->customer_name ?: '#'.($todayEntries->count()-$i), 0, 2)) }}
        </div>
        <div>
          <p class="text-sm font-medium">
            {{ $entry->customer_name ?: 'Customer #'.($todayEntries->count()-$i) }}
          </p>
          <p class="text-xs text-gray-400">{{ $entry->created_at->format('g:i A') }}</p>
        </div>
      </div>
      <div class="flex items-center gap-3">
        <span class="text-green-600 font-medium text-sm">+&#8369;{{ $entry->price }}</span>
        <form method="POST" action="{{ route('haircuts.destroy', $entry->id) }}">
          @csrf @method('DELETE')
          <button class="text-gray-300 hover:text-red-400 text-xs">&times;</button>
        </form>
      </div>
    </div>
  @empty
    <p class="text-sm text-center text-gray-400 py-6">No haircuts logged yet.</p>
  @endforelse
</div>
 
{{-- ===== WEEKLY TAB ===== --}}
<div id="tab-weekly" class="hidden">
  @php
    $weekEarned  = collect($weekDays)->sum('earned');
    $activeDays  = collect($weekDays)->filter(fn($d) => $d['count'] > 0)->count();
    $avgPerDay   = $activeDays > 0 ? round($weekTotal / $activeDays) : 0;
  @endphp
 
  <div class="grid grid-cols-3 gap-3 mb-6">
    <div class="bg-gray-100 rounded-xl p-4 text-center">
      <p class="text-xs text-gray-500 mb-1 uppercase tracking-wide">This week</p>
      <p class="text-2xl font-semibold">{{ $weekTotal }}</p>
    </div>
    <div class="bg-gray-100 rounded-xl p-4 text-center">
      <p class="text-xs text-gray-500 mb-1 uppercase tracking-wide">Earned</p>
      <p class="text-2xl font-semibold text-green-600">&#8369;{{ number_format($weekEarned) }}</p>
    </div>
    <div class="bg-gray-100 rounded-xl p-4 text-center">
      <p class="text-xs text-gray-500 mb-1 uppercase tracking-wide">Avg/day</p>
      <p class="text-2xl font-semibold">{{ $avgPerDay }}</p>
    </div>
  </div>
 
  @foreach ($weekDays as $day)
    @php $pct = min(100, round(($day['count']/13)*100)); @endphp
    <div class="bg-white border border-gray-100 rounded-xl p-4 mb-3">
      <div class="flex justify-between items-center mb-2">
        <span class="text-sm font-medium">
          {{ $day['label'] }}
          @if ($day['isToday'])
            <span class="ml-2 text-xs bg-green-50 text-green-600 px-2 py-0.5 rounded">Today</span>
          @endif
        </span>
        <span class="text-sm font-medium text-green-600">
          &#8369;{{ number_format($day['earned']) }}
        </span>
      </div>
      <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden mb-1">
        <div class="h-full bg-green-500 rounded-full" style="width: {{ $pct }}%"></div>
      </div>
      <p class="text-xs text-gray-400">
        {{ $day['count'] }} haircut{{ $day['count'] != 1 ? 's' : '' }}
        @if ($day['count'] > 0) &nbsp;&middot;&nbsp; {{ $pct }}% of daily goal @endif
      </p>
    </div>
  @endforeach
</div>
 
{{-- ===== RESERVATIONS TAB ===== --}}
<div id="tab-reservations" class="hidden">
 
  @if ($todayReservations->count() > 0)
    <div class="mb-4 bg-amber-50 border border-amber-200 rounded-xl px-4 py-3">
      <p class="text-sm font-medium text-amber-700 mb-1">
        Today's Appointments ({{ $todayReservations->count() }})
      </p>
      @foreach ($todayReservations as $r)
        <p class="text-sm text-amber-600">
          {{ \Carbon\Carbon::parse($r->reserved_time)->format('g:i A') }}
          &nbsp;&mdash;&nbsp; {{ $r->customer_name }}
          <span class="text-xs">({{ $r->status }})</span>
        </p>
      @endforeach
    </div>
  @endif
 
  <p class="text-xs text-gray-400 uppercase tracking-wide mb-3">Upcoming Reservations</p>
 
  @forelse ($reservations as $r)
    <div class="bg-white border border-gray-100 rounded-xl p-4 mb-3">
      <div class="flex items-start justify-between mb-2">
        <div>
          <p class="text-sm font-medium">{{ $r->customer_name }}</p>
          @if ($r->phone)
            <p class="text-xs text-gray-400">{{ $r->phone }}</p>
          @endif
        </div>
        <span class="text-xs px-2 py-1 rounded-full font-medium
          {{ $r->status === 'confirmed' ? 'bg-green-50 text-green-700' : 'bg-amber-50 text-amber-700' }}">
          {{ ucfirst($r->status) }}
        </span>
      </div>
 
      <p class="text-sm text-gray-500 mb-1">
        &#128197; {{ $r->reserved_date->format('D, M j Y') }}
        &nbsp;&middot;&nbsp;
        {{ \Carbon\Carbon::parse($r->reserved_time)->format('g:i A') }}
      </p>
 
      @if ($r->notes)
        <p class="text-xs text-gray-400 mb-3">Note: {{ $r->notes }}</p>
      @endif
 
      <div class="flex gap-2 flex-wrap mt-3">
        @if ($r->status === 'pending')
          <form method="POST" action="{{ route('reservations.confirm', $r->id) }}">
            @csrf
            <button class="text-xs bg-green-50 text-green-700 border border-green-200
                           px-3 py-1.5 rounded-lg hover:bg-green-100 transition">
              Confirm
            </button>
          </form>
        @endif
 
        <form method="POST" action="{{ route('reservations.done', $r->id) }}">
          @csrf
          <button class="text-xs bg-blue-50 text-blue-700 border border-blue-200
                         px-3 py-1.5 rounded-lg hover:bg-blue-100 transition">
            Mark as Done
          </button>
        </form>
 
        <form method="POST" action="{{ route('reservations.cancel', $r->id) }}"
              onsubmit="return confirm('Cancel this reservation?')">
          @csrf
          <button class="text-xs text-red-400 border border-red-200
                         px-3 py-1.5 rounded-lg hover:bg-red-50 transition">
            Cancel
          </button>
        </form>
 
        <form method="POST" action="{{ route('reservations.destroy', $r->id) }}"
              onsubmit="return confirm('Delete this reservation?')" class="ml-auto">
          @csrf @method('DELETE')
          <button class="text-xs text-gray-300 hover:text-red-400">&times; Delete</button>
        </form>
      </div>
    </div>
  @empty
    <p class="text-sm text-center text-gray-400 py-8">No upcoming reservations.</p>
  @endforelse
</div>
 
{{-- ===== SUMMARY TAB ===== --}}
<div id="tab-summary" class="hidden">
 
  {{-- Overall stats --}}
  <p class="text-xs text-gray-400 uppercase tracking-wide mb-3">All-Time Summary</p>
  <div class="grid grid-cols-2 gap-3 mb-6">
    <div class="bg-gray-100 rounded-xl p-4 text-center">
      <p class="text-xs text-gray-500 mb-1 uppercase tracking-wide">Total Customers</p>
      <p class="text-2xl font-semibold">{{ $overallTotal }}</p>
    </div>
    <div class="bg-gray-100 rounded-xl p-4 text-center">
      <p class="text-xs text-gray-500 mb-1 uppercase tracking-wide">Total Earned</p>
      <p class="text-2xl font-semibold text-green-600">&#8369;{{ number_format($overallEarned) }}</p>
    </div>
    <div class="bg-gray-100 rounded-xl p-4 text-center">
      <p class="text-xs text-gray-500 mb-1 uppercase tracking-wide">This Month</p>
      <p class="text-2xl font-semibold">{{ $overallThisMonth }}</p>
    </div>
    <div class="bg-gray-100 rounded-xl p-4 text-center">
      <p class="text-xs text-gray-500 mb-1 uppercase tracking-wide">Month Earned</p>
      <p class="text-2xl font-semibold text-green-600">&#8369;{{ number_format($overallMonthEarned) }}</p>
    </div>
  </div>
 
  {{-- Daily summary from stored procedure --}}
  <p class="text-xs text-gray-400 uppercase tracking-wide mb-3">Today's Summary (via Stored Procedure)</p>
  @if ($dailySummary)
    <div class="bg-white border border-gray-100 rounded-xl overflow-hidden mb-6">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
          <tr>
            <th class="text-left px-4 py-3 text-xs text-gray-500 font-medium">Date</th>
            <th class="text-center px-4 py-3 text-xs text-gray-500 font-medium">Customers</th>
            <th class="text-right px-4 py-3 text-xs text-gray-500 font-medium">Earned</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-b border-gray-50">
            <td class="px-4 py-3 text-gray-600">{{ $dailySummary->report_date }}</td>
            <td class="px-4 py-3 text-center font-medium">{{ $dailySummary->total_customers }}</td>
            <td class="px-4 py-3 text-right text-green-600 font-medium">
              &#8369;{{ number_format($dailySummary->total_earned ?? 0) }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  @endif
 
  {{-- Weekly breakdown from stored procedure --}}
  <p class="text-xs text-gray-400 uppercase tracking-wide mb-3">This Week's Breakdown (via Stored Procedure)</p>
  <div class="bg-white border border-gray-100 rounded-xl overflow-hidden mb-6">
    <table class="w-full text-sm">
      <thead class="bg-gray-50 border-b border-gray-100">
        <tr>
          <th class="text-left px-4 py-3 text-xs text-gray-500 font-medium">Day</th>
          <th class="text-center px-4 py-3 text-xs text-gray-500 font-medium">Customers</th>
          <th class="text-right px-4 py-3 text-xs text-gray-500 font-medium">Earned</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($weeklySummary as $row)
          <tr class="border-b border-gray-50">
            <td class="px-4 py-3 text-gray-600">{{ $row->day_name }}, {{ $row->day }}</td>
            <td class="px-4 py-3 text-center font-medium">{{ $row->total_customers }}</td>
            <td class="px-4 py-3 text-right text-green-600 font-medium">
              &#8369;{{ number_format($row->total_earned) }}
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="3" class="px-4 py-6 text-center text-gray-400">No data this week yet.</td>
          </tr>
        @endforelse
      </tbody>
      @if (count($weeklySummary) > 0)
        <tfoot class="bg-gray-50 border-t border-gray-200">
          <tr>
            <td class="px-4 py-3 text-xs font-semibold text-gray-600">Total</td>
            <td class="px-4 py-3 text-center font-semibold">
              {{ collect($weeklySummary)->sum('total_customers') }}
            </td>
            <td class="px-4 py-3 text-right font-semibold text-green-600">
              &#8369;{{ number_format(collect($weeklySummary)->sum('total_earned')) }}
            </td>
          </tr>
        </tfoot>
      @endif
    </table>
  </div>
 
  {{-- Reservation summary --}}
  <p class="text-xs text-gray-400 uppercase tracking-wide mb-3">Reservation Summary</p>
  @php
    $totalRes     = \App\Models\Reservation::count();
    $pendingRes   = \App\Models\Reservation::where('status','pending')->count();
    $confirmedRes = \App\Models\Reservation::where('status','confirmed')->count();
    $doneRes      = \App\Models\Reservation::where('status','done')->count();
    $cancelledRes = \App\Models\Reservation::where('status','cancelled')->count();
  @endphp
  <div class="bg-white border border-gray-100 rounded-xl overflow-hidden mb-4">
    <table class="w-full text-sm">
      <thead class="bg-gray-50 border-b border-gray-100">
        <tr>
          <th class="text-left px-4 py-3 text-xs text-gray-500 font-medium">Status</th>
          <th class="text-right px-4 py-3 text-xs text-gray-500 font-medium">Count</th>
        </tr>
      </thead>
      <tbody>
        <tr class="border-b border-gray-50">
          <td class="px-4 py-3"><span class="text-amber-600">Pending</span></td>
          <td class="px-4 py-3 text-right font-medium">{{ $pendingRes }}</td>
        </tr>
        <tr class="border-b border-gray-50">
          <td class="px-4 py-3"><span class="text-green-600">Confirmed</span></td>
          <td class="px-4 py-3 text-right font-medium">{{ $confirmedRes }}</td>
        </tr>
        <tr class="border-b border-gray-50">
          <td class="px-4 py-3"><span class="text-blue-600">Done</span></td>
          <td class="px-4 py-3 text-right font-medium">{{ $doneRes }}</td>
        </tr>
        <tr class="border-b border-gray-50">
          <td class="px-4 py-3"><span class="text-red-400">Cancelled</span></td>
          <td class="px-4 py-3 text-right font-medium">{{ $cancelledRes }}</td>
        </tr>
        <tr class="bg-gray-50">
          <td class="px-4 py-3 font-semibold text-xs">Total</td>
          <td class="px-4 py-3 text-right font-semibold">{{ $totalRes }}</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
 
{{-- ===== SETTINGS TAB ===== --}}
<div id="tab-settings" class="hidden">
 
  @if(session('success'))
    <div class="mb-4 bg-green-50 border border-green-200 text-green-700
                text-sm rounded-lg px-4 py-3">
      {{ session('success') }}
    </div>
  @endif
 
  <form method="POST" action="{{ route('settings.update') }}">
    @csrf
 
    <div class="bg-white border border-gray-100 rounded-xl divide-y divide-gray-100 mb-4">
 
      {{-- Price --}}
      <div class="flex items-center justify-between px-4 py-3">
        <label class="text-sm text-gray-600">Price per haircut (&#8369;)</label>
        <input type="number" name="haircut_price"
               value="{{ $settings['haircut_price'] }}"
               min="1" max="9999"
               class="w-24 text-right border border-gray-200 rounded-lg px-2 py-1
                      text-sm text-green-600 font-medium focus:outline-none
                      focus:ring-1 focus:ring-green-400" />
      </div>
 
      {{-- Operating days --}}
      <div class="flex items-center justify-between px-4 py-3">
        <label class="text-sm text-gray-600">Operating days</label>
        <input type="text" name="operating_days"
               value="{{ $settings['operating_days'] }}"
               class="w-36 text-right border border-gray-200 rounded-lg px-2 py-1
                      text-sm text-green-600 font-medium focus:outline-none
                      focus:ring-1 focus:ring-green-400" />
      </div>
 
      {{-- Weekly target --}}
      <div class="flex items-center justify-between px-4 py-3">
        <label class="text-sm text-gray-600">Weekly target</label>
        <input type="text" name="weekly_target"
               value="{{ $settings['weekly_target'] }}"
               class="w-36 text-right border border-gray-200 rounded-lg px-2 py-1
                      text-sm text-green-600 font-medium focus:outline-none
                      focus:ring-1 focus:ring-green-400" />
      </div>
 
      {{-- Min weekly revenue --}}
      <div class="flex items-center justify-between px-4 py-3">
        <label class="text-sm text-gray-600">Min weekly revenue (&#8369;)</label>
        <input type="number" name="min_weekly_revenue"
               value="{{ $settings['min_weekly_revenue'] }}"
               min="0"
               class="w-24 text-right border border-gray-200 rounded-lg px-2 py-1
                      text-sm text-green-600 font-medium focus:outline-none
                      focus:ring-1 focus:ring-green-400" />
      </div>
 
      {{-- Max weekly revenue --}}
      <div class="flex items-center justify-between px-4 py-3">
        <label class="text-sm text-gray-600">Max weekly revenue (&#8369;)</label>
        <input type="number" name="max_weekly_revenue"
               value="{{ $settings['max_weekly_revenue'] }}"
               min="0"
               class="w-24 text-right border border-gray-200 rounded-lg px-2 py-1
                      text-sm text-green-600 font-medium focus:outline-none
                      focus:ring-1 focus:ring-green-400" />
      </div>
 
      {{-- Payment mode --}}
      <div class="flex items-center justify-between px-4 py-3">
        <label class="text-sm text-gray-600">Payment mode</label>
        <input type="text" name="payment_mode"
               value="{{ $settings['payment_mode'] }}"
               class="w-36 text-right border border-gray-200 rounded-lg px-2 py-1
                      text-sm text-green-600 font-medium focus:outline-none
                      focus:ring-1 focus:ring-green-400" />
      </div>
 
    </div>
 
    <button type="submit"
            class="w-full bg-green-600 text-white font-medium py-3 rounded-xl
                   hover:bg-green-700 transition text-sm mb-4">
      Save Settings
    </button>
  </form>
 
  {{-- Danger zone --}}
  <form method="POST" action="{{ route('haircuts.resetDay') }}"
        class="mb-3" onsubmit="return confirm('Clear today\'s log?')">
    @csrf
    <button class="w-full border border-gray-200 rounded-xl py-3 text-sm
                   text-gray-500 hover:bg-gray-50 transition">
      Clear today's log
    </button>
  </form>
 
  <form method="POST" action="{{ route('haircuts.resetAll') }}"
        onsubmit="return confirm('Reset ALL data? This cannot be undone.')">
    @csrf
    <button class="w-full border border-red-200 rounded-xl py-3 text-sm
                   text-red-400 hover:bg-red-50 transition">
      Reset all data
    </button>
  </form>
</div>
 
{{-- TAB SCRIPT --}}
<script>
  const tabs = ['today','weekly','reservations','summary','settings'];
  function showTab(name) {
    tabs.forEach(t => {
      document.getElementById('tab-'+t).classList.toggle('hidden', t !== name);
      const btn = document.getElementById('tab-btn-'+t);
      btn.classList.toggle('border-green-500', t === name);
      btn.classList.toggle('text-green-600',   t === name);
      btn.classList.toggle('border-transparent', t !== name);
      btn.classList.toggle('text-gray-400',    t !== name);
    });
  }
  showTab('today');
</script>
 
@endsection