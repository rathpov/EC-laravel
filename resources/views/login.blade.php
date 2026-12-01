<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Collection Trend</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-50 flex items-center justify-center h-screen font-['Plus_Jakarta_Sans']">

    <div class="bg-white rounded-[2.5rem] p-8 max-w-md w-full relative shadow-xl border border-gray-100">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-serif italic font-extrabold text-gray-900">Admin Sign In</h2>
            <p class="text-xs text-gray-500 mt-1">Enter admin credentials to access dashboard.</p>
        </div>

        <!-- Form Login with Admin Credentials -->
        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">EMAIL ADDRESS</label>
                <input type="email" name="email" required value="admin@gmail.com" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-xs outline-none focus:ring-2 focus:ring-sky-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">PASSWORD</label>
                <input type="password" name="password" required value="123456789" class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-3 text-xs outline-none focus:ring-2 focus:ring-sky-500">
            </div>

            <button type="submit" class="w-full py-3.5 bg-red-500 text-white text-xs font-black uppercase tracking-wider rounded-xl shadow-lg hover:bg-red-600 transition">
                Sign In as Admin
            </button>
        </form>
        
        <div class="mt-4 text-center">
            <a href="{{ route('home') }}" class="text-xs text-gray-500 hover:underline">&larr; Back to Home</a>
        </div>
    </div>

</body>
</html>