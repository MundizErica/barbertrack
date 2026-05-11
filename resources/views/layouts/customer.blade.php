<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Haircut – BarberTrack</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
 
  {{-- Customer Nav: simple, no admin links --}}
  <nav class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
    <span class="text-lg font-semibold">
      <span class="text-green-600">✂</span> BarberTrack
    </span>
    <span class="text-sm text-gray-400">{{ now()->format('D, M j Y') }}</span>
  </nav>
 
  <div class="max-w-lg mx-auto px-4 py-8">
    @if(session('success'))
      <div class="mb-4 bg-green-50 border border-green-200 text-green-700
                  text-sm rounded-lg px-4 py-3">
        {{ session('success') }}
      </div>
    @endif
    @yield('content')
  </div>
 
</body>
</html>