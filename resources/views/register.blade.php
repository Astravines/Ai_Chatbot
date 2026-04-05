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
            <div class="bg-white">
                <div class="p-8 rounded-2xl shadow-xl">
                    <div class="text-center">
                        <h1 class="text-3xl font-bold text-gray-800 mb-2">
                            Create Account
                        </h1>
                        <p class="text-gray-600">
                            Sign up to get started
                        </p>
                    </div>
                    <form method="POST" action="{{ route('register') }}" class="mt-8">
                        @csrf
                        <div class="mb-5">
                            <label for="name" class="block text-gray-700 font-medium mb-2">
                                Name
                            </label>
                            <input 
                                type="text" 
                                name="name" 
                                id="name" 
                                value="{{ old('name') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition @error('name') border-red-500 bg-red-50 @enderror"
                                placeholder="Your Name"
                                required
                                autofocus
                            >
                            @error('name')
                                <span class="text-red-600 text-sm mt-1">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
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
                                placeholder="your@email.com"
                                required
                            >
                            @error('email')
                                <span class="text-red-600 text-sm mt-1">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div class="mb-5">
                            <label for="password" class="block text-gray-700 font-medium mb-2">
                                Password
                            </label>
                            <input 
                                type="password" 
                                name="password" 
                                id="password" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition @error('password') border-red-500 bg-red-50 @enderror"
                                placeholder="********"
                                required
                            >
                            @error('password')
                                <span class="text-red-600 text-sm mt-1">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                        <div class="mb-5">
                            <label for="password_confirmation" class="block text-gray-700 font-medium mb-2">
                                Confirm Password
                            </label>
                            <input 
                                type="password" 
                                name="password_confirmation" 
                                id="password_confirmation"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
                                placeholder="********"
                                required
                            >
                        </div>
                        <button type="submit" class="w-full bg-blue-500 text-white py-3 rounded-lg hover:bg-blue-600 transition">
                            Register
                        </button>
                    </form>
                    <div class="mt-6 text-center">
                        <p class="text-gray-600">
                            Already have an account?
                            <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                                Log in
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>