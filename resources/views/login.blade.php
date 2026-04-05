<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Document</title>
</head>
<body>
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-12">
    <div class="container mx-auto px-4">
        <div class="max-w-md mx-auto">
            {{-- Login Card --}}
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="p-8">
                    {{-- Header --}}
                    <div class="text-center mb-8">
                        <h1 class="text-3xl font-bold text-gray-800 mb-2">
                            Welcome
                        </h1>
                        <p class="text-gray-600">
                            Sign in to your account
                        </p>
                    </div>
                    
                    {{-- Session Status --}}
                    @if (session('status'))
                        <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 rounded">
                            <p class="text-green-600 text-sm">{{ session('status') }}</p>
                        </div>
                    @endif
                    
                    {{-- Login Form --}}
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        
                        {{-- Email Field --}}
                        <div class="mb-5">
                            <label for="email" class="block text-gray-700 font-medium mb-2">
                                Email Address
                            </label>
                            <input 
                                type="email" 
                                name="email" 
                                id="email" 
                                value="{{ old('email') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition @error('email') border-red-500 bg-red-50 @enderror"
                                placeholder="you@example.com"
                                required
                                autofocus
                            >
                            @error('email')
                                <span class="text-red-600 text-sm mt-1">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        
                        {{-- Password Field --}}
                        <div class="mb-5">
                            <label for="password" class="block text-gray-700 font-medium mb-2">
                                Password
                            </label>
                            <input 
                                type="password" 
                                name="password" 
                                id="password" 
                               
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                                placeholder="********"
                                required
                            >
                            @error('password')
                                <span class="text-red-600 text-sm mt-1">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        
                        {{-- Remember Me & Forgot Password --}}
                        <div class="flex items-center justify-between mb-6">
                            <label class="flex items-center">
                                <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-600 shadow-sm">
                                <span class="ml-2 text-sm text-gray-600">Remember me</span>
                            </label>
                            
                            <a href="#" class="text-sm text-blue-600 hover:text-blue-800">
                                Forgot your password?
                            </a>
                        </div>
                        
                        {{-- Submit Button --}}
                        <button 
                            type="submit" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition duration-200"
                        >
                            Login
                        </button>
                    </form>
                    
                    {{-- Register Link --}}
                    <div class="mt-6 text-center">
                        <p class="text-gray-600">
                            Don't have an account?
                            <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                Sign up
                            </a>
                        </p>
                    </div>
                </div>
                
                {{-- Demo Credentials --}}
                <div class="bg-gray-50 px-8 py-4 border-t">
                    <p class="text-sm text-gray-600 text-center mb-2">
                        Demo Account Credentials
                    </p>
                    <p class="text-xs text-gray-500 text-center">
                        Email: demo@example.com<br>
                        Password: password
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>