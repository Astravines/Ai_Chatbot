{{-- sidebar --}}
<div x-data="{ open: false, chatOpen: true, darkMode: false }" 
     x-init="
        darkMode = localStorage.getItem('darkMode') === 'true';
        if(darkMode) document.body.classList.add('dark');
        $watch('darkMode', value => {
            localStorage.setItem('darkMode', value);
            if(value) document.body.classList.add('dark');
            else document.body.classList.remove('dark');
        });
     "
     class="w-74 bg-slate-800 p-6 flex flex-col h-screen sidebar">
    
    <h2 class="text-xl font-bold text-white mb-6">Laravel SDK chatbot</h2>
    
    {{-- Main Navigation Area --}}
    <div class="flex-1 flex flex-col min-h-0">
        <nav class="space-y-4 flex-shrink-0">
            <a href="{{ route('chat.index') }}" 
               class="flex items-center gap-3 px-2 py-3 rounded-xl transition-all duration-200 border border-gray-300
               {{ request()->routeIs('chat.index') ? ' bg-white text-black hover:bg-slate-300 shadow-lg' : 'bg-gray-600 text-white hover:bg-slate-700 hover:text-white' }}">
                {{-- Message Logo --}}
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                <span>New Chat</span>
            </a>
        </nav>
        
        {{-- Chat Section with Scroll --}}
        <div class="flex flex-col flex-1 min-h-0 mt-4">
            {{-- Chat Header (Collapsible) --}}
            <div class="flex text-white items-center gap-3 px-2 py-3 rounded-xl transition-all duration-200 cursor-pointer flex-shrink-0 hover:bg-slate-700"
                 @click="chatOpen = !chatOpen">
                <span class="font-medium">Chat History</span>
                <svg :class="chatOpen ? 'rotate-180' : ''" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </div>
            
            {{-- Chat List Container with Scroll --}}
            <div x-show="chatOpen" 
                 x-collapse
                 class="flex-1 min-h-0 mt-2"
                 style="display: none;">
                <div id="chatList" 
                     class="space-y-2 h-full overflow-y-auto custom-scrollbar pr-1"
                      style="max-height: calc(100vh - 320px);">
                    {{-- Chat items will be dynamically loaded here --}}
                    <div class="text-gray-500 text-sm text-center py-4">
                        No chat history
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Settings Section --}}
    <div class="flex-shrink-0 pt-4 border-t border-gray-600 relative">
        {{-- setting button --}}
        <button @click="open = !open" class="w-full flex items-center justify-between px-4 py-2 bg-slate-700 text-gray-300 hover:text-white hover:bg-gray-600 rounded-lg transition">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543-.826-3.31z"></path>
                </svg>
                <span>Settings</span>
            </div>
            {{-- Arrow Icon --}}
            <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>

        <div x-show="open" 
             @click.away="open = false"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform -translate-y-2"
             x-transition:enter-end="opacity-100 transform translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 transform translate-y-0"
             x-transition:leave-end="opacity-0 transform -translate-y-2"
             class="absolute bottom-full left-4 right-4 mb-2 bg-slate-700 rounded-lg shadow-lg"
             style="display: none;">
            
            {{-- User Info --}}
            <div class="p-3 border-b border-slate-600">
                <div class="flex items-center gap-3">
                    {{-- User Icon --}}
                    <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-white text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                        <p class="text-gray-400 text-xs truncate">{{ auth()->user()->email }}</p>
                    </div>
                </div>   
            </div>
            
            {{-- Dark Mode Toggle --}}
            <button @click="darkMode = !darkMode" 
                    class="flex items-center justify-between w-full px-3 py-2 text-gray-300 hover:bg-slate-600 transition-colors">
                <span x-text="darkMode ? 'Light Mode' : 'Dark Mode'"></span>
                <span x-text="darkMode ? '☀️' : '🌙'"></span>
            </button>
            
            {{-- logout button --}}
            <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-600">
                @csrf
                <button type="submit" class="w-full flex items-center justify-between px-4 py-2 text-gray-300 hover:text-white hover:bg-red-600/20 rounded-lg transition">
                    <span>Logout</span>     
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                </button>
            </form>
        </div>  
    </div>
</div>
