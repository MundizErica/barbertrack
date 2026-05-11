<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BarberTrack Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
 
  {{-- Admin Nav --}}
  <nav class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
    <a href="{{ route('home') }}" class="text-lg font-semibold hover:opacity-80">
      <span class="text-green-600">✂</span> BarberTrack
      <span class="text-xs text-gray-400 font-normal ml-1">Admin</span>
    </a>
    <div class="flex items-center gap-4">
      <span class="text-sm text-gray-400 hidden sm:block">
        {{ now()->format('D, M j Y') }}
      </span>
      <a href="{{ route('book') }}" target="_blank"
         class="text-sm text-green-600 border border-green-200
                px-3 py-1.5 rounded-lg hover:bg-green-50 transition">
        Booking Page
      </a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
                class="text-sm text-gray-500 border border-gray-200
                       px-3 py-1.5 rounded-lg hover:bg-gray-50 transition">
          Logout
        </button>
      </form>
    </div>
  </nav>
 
  {{-- Flash message --}}
  @if(session('success'))
    <div class="max-w-2xl mx-auto px-4 pt-4">
      <div class="bg-green-50 border border-green-200 text-green-700
                  text-sm rounded-lg px-4 py-3">
        {{ session('success') }}
      </div>
    </div>
  @endif
 
  <div class="max-w-2xl mx-auto px-4 py-6">
    @yield('content')
  </div>
 
</body>
</html>