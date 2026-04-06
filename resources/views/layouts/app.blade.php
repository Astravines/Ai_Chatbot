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
        transition: background-color 0.3s ease, color 0.3s ease;
    }
    body.dark {
        background-color: #000000 !important;
        color: #ffffff;
    }
    body.dark .bg-gray-50, 
    body.dark .bg-white {
        background-color: #000000 !important;
        color: #ffffff !important;
    }
    body.dark .bg-slate-800 {
        background-color: #000000 !important;
        border-right: 1px solid #1f2937 !important;
    }
    body.dark #chatList li.bg-white {
        border: 1px solid #374151 !important;
    }
    body.dark .border-gray-300 {
        border-color: #3e4e68 !important;
    }
    body.dark .text-gray-800,{
        color: #f3f4f6 !important;
        
    }
    
    body.dark input {
        background-color: #1f2937 !important;
        color: #ffffff !important;
        border-color: #3f3f46 !important;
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
<body class="bg-gray-50 dark:bg-black">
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