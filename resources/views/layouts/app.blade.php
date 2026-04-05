<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>@yield('title')</title>
    <style>
    body {
        transition: background-color 0.3s ease;
    }
    body.dark {
        background-color: #111827;
    }
    body.dark .bg-white {
        background-color: #1f2937;
    }
    body.dark .text-gray-800 {
        color: #f3f4f6;
    }
       .custom-scrollbar {
        scrollbar-width: none;
      
    }
    
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-track {
        background: #2d3748;
        border-radius: 10px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #4a5568;
        border-radius: 10px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #718096;
    }
    
    /* Smooth transitions */
    .rotate-180 {
        transform: rotate(180deg);
    }
</style>
</head>
<body>
    <div class="flex min-h-screen">
        @include('partials.sidebar')
        <div class="flex-1">
            {{-- @include('partials.navbar') --}}
            @yield('content')
        </div>
    </div>
    <script src="{{asset('assets/vendor/chat_list.js')}}"></script>
   @yield('scripts')
</body>
</html>