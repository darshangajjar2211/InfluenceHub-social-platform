<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration - InfluenceHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#fafafa] min-h-screen flex items-center justify-center text-slate-900 antialiased selection:bg-slate-200">

    <div class="w-full max-w-[400px] p-6">
        <!-- Minimalist Header -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-black rounded-lg mb-6 shadow-sm">
                <i class="fa-solid fa-user-plus text-xl text-white"></i>
            </div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Create Admin Account</h1>
            <p class="text-slate-500 mt-2 text-sm font-medium">Register a new administrator account for InfluenceHub.</p>
        </div>

        <!-- Registration Card -->
        <div class="bg-white rounded-xl p-8 border border-slate-200 shadow-[0_2px_10px_rgba(0,0,0,0.04)] relative">

            <div class="absolute top-0 left-0 w-full h-1 bg-slate-900 rounded-t-xl"></div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-100 text-green-600 p-3 rounded-lg mb-6 text-sm flex items-start gap-2">
                    <i class="fa-solid fa-circle-check mt-0.5"></i>
                    <p class="font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-100 text-red-600 p-3 rounded-lg mb-6 text-sm flex items-start gap-2">
                    <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                    <ul class="font-medium">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.register.post') }}" method="POST">
                @csrf
                <div class="space-y-5 mt-2">
                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3 text-slate-900 text-sm focus:outline-none focus:bg-white focus:border-slate-400 focus:ring-4 focus:ring-slate-100 transition-all @error('name') border-red-300 focus:border-red-400 focus:ring-red-50 @enderror" placeholder="John Doe">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3 text-slate-900 text-sm focus:outline-none focus:bg-white focus:border-slate-400 focus:ring-4 focus:ring-slate-100 transition-all @error('email') border-red-300 focus:border-red-400 focus:ring-red-50 @enderror" placeholder="admin@admin.com">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                        <div class="relative">
                            <input type="password" name="password" id="password" required class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3 pr-10 text-slate-900 text-sm focus:outline-none focus:bg-white focus:border-slate-400 focus:ring-4 focus:ring-slate-100 transition-all @error('password') border-red-300 focus:border-red-400 focus:ring-red-50 @enderror" placeholder="••••••••">
                            <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 transition-colors focus:outline-none">
                                <i class="fa-regular fa-eye text-sm" id="eye-icon"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">Confirm Password</label>
                        <input type="password" name="password_confirmation" required class="w-full bg-slate-50 border border-slate-200 rounded-lg py-2.5 px-3 text-slate-900 text-sm focus:outline-none focus:bg-white focus:border-slate-400 focus:ring-4 focus:ring-slate-100 transition-all" placeholder="••••••••">
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 focus:ring-4 focus:ring-slate-200 text-white font-medium py-2.5 px-4 rounded-lg text-sm transition-all flex items-center justify-center gap-2 mt-2">
                        Create Account <i class="fa-solid fa-user-plus text-xs"></i>
                    </button>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <div class="mt-8 text-center flex flex-col items-center">
            <p class="text-xs text-slate-400 font-medium flex items-center justify-center gap-2 mb-4 bg-slate-100 py-1.5 px-3 rounded-full border border-slate-200">
                <i class="fa-solid fa-shield-halved text-slate-500"></i> Authorized Personnel Only
            </p>
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.login') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
                    Already have an account?
                </a>
                <span class="text-slate-300">|</span>
                <a href="{{ route('website.home') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
                    Return to Public Website
                </a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>