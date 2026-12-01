<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Collection Trend</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,600;1,800;1,900&family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            blue: '#0284C7',
                            sky: '#38BDF8',
                            red: '#EF4444',
                            yellow: '#FACC15',
                            dark: '#111111',
                            grayBg: '#38BDF8'
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-brand-grayBg text-gray-900 antialiased flex items-center justify-center min-h-screen p-4">

    <!-- Signup Card Container -->
    <div class="bg-white rounded-[2.5rem] p-8 sm:p-10 max-w-md w-full relative shadow-2xl border border-gray-100">
        
        <!-- Header -->
        <div class="mb-8 text-center">
            <a href="{{ route('home') }}" class="text-2xl font-serif italic font-extrabold tracking-tight text-gray-900 inline-flex items-center gap-1.5 mb-2">
                <span class="text-brand-blue">Collection</span>
                <span class="text-gray-800 font-sans font-black tracking-widest text-xs uppercase bg-yellow-300 px-1.5 py-0.5 rounded shadow-sm">TREND</span>
            </a>
            <h2 class="text-2xl font-serif italic font-extrabold text-gray-900 mt-2">Create Account</h2>
            <p class="text-xs text-gray-500 mt-1">Join us and enjoy exclusive drops & offers.</p>
        </div>

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-600 text-xs rounded-xl p-3 space-y-1">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Status / Flash Message -->
        @if (session('status'))
            <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs rounded-xl p-3">
                {{ session('status') }}
            </div>
        @endif

        <!-- Signup Form -->
        <form action="{{ route('signup.store') }}" method="POST" class="space-y-4">
            @csrf
            
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">FULL NAME</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Pov Ratha" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-xs outline-none focus:ring-2 focus:ring-brand-blue transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">EMAIL ADDRESS</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="povmeala3@gmail.com" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-xs outline-none focus:ring-2 focus:ring-brand-blue transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">PASSWORD</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-xs outline-none focus:ring-2 focus:ring-brand-blue transition">
            </div>

            <button type="submit" class="w-full py-3.5 bg-brand-red text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-lg hover:bg-red-600 transition">
                Sign Up
            </button>
        </form>

        <!-- Footer Links -->
        <div class="mt-6 text-center space-y-2">
            <p class="text-xs text-gray-500">
                Already have an account? 
                <a href="{{ route('login') }}" class="text-brand-blue font-bold hover:underline">Sign In</a>
            </p>
            <div>
                <a href="{{ route('home') }}" class="text-xs text-gray-400 hover:text-gray-600 transition">&larr; Back to Home</a>
            </div>
        </div>

    </div>

</body>
</html>