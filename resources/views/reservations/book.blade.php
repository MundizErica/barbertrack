@extends('layouts.customer')
@section('content')
 
<div class="max-w-md mx-auto">
 
  @if(session('booked'))
    <div class="bg-green-50 border border-green-200 rounded-2xl p-6 text-center mb-6">
      <div class="text-3xl mb-2">✅</div>
      <p class="text-green-700 font-semibold text-lg mb-1">Booking received!</p>
      <p class="text-green-600 text-sm">We will confirm your schedule shortly.</p>
      <a href="{{ route('book') }}"
         class="inline-block mt-4 text-sm text-green-700 underline">
        Book another slot
      </a>
    </div>
  @endif
 
  <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm">
    <h2 class="text-lg font-semibold mb-1">Book a Haircut</h2>
    <p class="text-sm text-gray-400 mb-5">
      Fill in your details and preferred schedule.
      &nbsp;·&nbsp; &#8369;{{ $price }} per haircut
      &nbsp;·&nbsp; {{ $operatingDays }}
    </p>
 
    <form method="POST" action="{{ route('book.store') }}">
      @csrf
 
      {{-- Name --}}
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-600 mb-1">
          Your Name <span class="text-red-400">*</span>
        </label>
        <input type="text" name="customer_name"
               value="{{ old('customer_name') }}"
               placeholder="e.g. Juan dela Cruz"
               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm
                      focus:outline-none focus:ring-1 focus:ring-green-400
                      @error('customer_name') border-red-400 @enderror" />
        @error('customer_name')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>
 
      {{-- Phone --}}
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-600 mb-1">
          Phone Number (optional)
        </label>
        <input type="text" name="phone"
               value="{{ old('phone') }}"
               placeholder="e.g. 09171234567"
               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm
                      focus:outline-none focus:ring-1 focus:ring-green-400" />
      </div>
 
      {{-- Date --}}
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-600 mb-1">
          Preferred Date <span class="text-red-400">*</span>
        </label>
        <input type="date" name="reserved_date"
               value="{{ old('reserved_date') }}"
               min="{{ date('Y-m-d') }}"
               class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm
                      focus:outline-none focus:ring-1 focus:ring-green-400
                      @error('reserved_date') border-red-400 @enderror" />
        @error('reserved_date')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>
 
      {{-- Time --}}
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-600 mb-1">
          Preferred Time <span class="text-red-400">*</span>
        </label>
        <select name="reserved_time"
                class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm
                       focus:outline-none focus:ring-1 focus:ring-green-400">
          <option value="">-- Select a time --</option>
          @foreach (['8:00','8:30','9:00','9:30','10:00','10:30',
                     '11:00','11:30','13:00','13:30','14:00','14:30',
                     '15:00','15:30','16:00','16:30','17:00'] as $t)
            <option value="{{ $t }}:00"
              {{ old('reserved_time') == $t.':00' ? 'selected' : '' }}>
              {{ \Carbon\Carbon::createFromFormat('H:i', $t)->format('g:i A') }}
            </option>
          @endforeach
        </select>
        @error('reserved_time')
          <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
      </div>
 
      {{-- Notes --}}
      <div class="mb-6">
        <label class="block text-sm font-medium text-gray-600 mb-1">
          Notes (optional)
        </label>
        <textarea name="notes" rows="2"
                  placeholder="e.g. I want a fade cut"
                  class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm
                         focus:outline-none focus:ring-1 focus:ring-green-400
                         resize-none">{{ old('notes') }}</textarea>
      </div>
 
      <button type="submit"
              class="w-full bg-green-600 text-white font-medium py-3
                     rounded-xl hover:bg-green-700 transition text-sm">
        Confirm Booking
      </button>
    </form>
  </div>
 
  <p class="text-center text-xs text-gray-400 mt-4">
    {{ $operatingDays }} &nbsp;&middot;&nbsp; &#8369;{{ $price }} per haircut
  </p>
 
</div>
@endsection