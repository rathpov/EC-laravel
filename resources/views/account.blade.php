<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account - Collection Trend</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@1,700;1,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

    @php
        $currentName = $user->name ?? session('user_name', 'User');
        $currentEmail = $user->email ?? session('user_email', '');
        $avatarUrl = (!empty($user->avatar))
            ? asset('storage/' . $user->avatar)
            : session('user_avatar');
    @endphp

    <!-- Top Bar -->
    <header class="bg-white border-b border-gray-100 sticky top-0 z-30">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 md:h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-2xl font-serif italic font-extrabold text-gray-900 flex items-center gap-1.5">
                <span class="text-brand-blue">Collection</span>
                <span class="text-gray-800 font-sans font-black tracking-widest text-xs uppercase bg-yellow-300 px-1.5 py-0.5 rounded">Trend</span>
            </a>

            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="text-xs font-bold text-gray-600 hover:text-brand-blue flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Back to Home</span>
                </a>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-xs font-bold text-red-500 hover:underline">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 max-w-4xl w-full mx-auto px-4 sm:px-6 py-10">
        <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-gradient-to-r from-sky-500 to-brand-blue text-white p-6 sm:p-8 rounded-3xl shadow-lg">
            <div class="flex items-center gap-4">
                @if($avatarUrl)
                    <img id="bannerAvatarImg" src="{{ $avatarUrl }}" alt="{{ $currentName }}"
                        class="w-16 h-16 rounded-full object-cover border-2 border-white shadow bg-white">
                @else
                    <div id="bannerAvatarInitial"
                        class="w-16 h-16 rounded-full bg-white text-brand-blue font-black text-2xl flex items-center justify-center uppercase shadow">
                        {{ mb_substr($currentName, 0, 1) }}
                    </div>
                @endif
                <div>
                    <p class="text-xs uppercase tracking-wider text-sky-100 font-bold">My Account</p>
                    <h1 class="text-2xl sm:text-3xl font-extrabold">{{ $currentName }}</h1>
                    <p class="text-xs text-sky-100 mt-0.5">{{ $currentEmail }}</p>
                </div>
            </div>
            <a href="{{ route('shop') }}" class="inline-flex items-center justify-center gap-2 bg-white text-gray-900 text-xs font-extrabold uppercase tracking-wider px-5 py-3 rounded-full hover:bg-yellow-300 transition shadow">
                <i class="fa-solid fa-bag-shopping"></i>
                <span>Go Shopping</span>
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-bold flex items-center gap-2">
                <i class="fa-solid fa-circle-check text-lg"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm font-semibold">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-gray-100">
            <h2 class="text-xl font-extrabold text-gray-900 pb-4 mb-6 border-b border-gray-100 flex items-center gap-2">
                <i class="fa-solid fa-user-pen text-brand-blue"></i>
                <span>កែប្រែព័ត៌មានផ្ទាល់ខ្លួន (Edit Personal Information)</span>
            </h2>

            <form action="{{ route('account.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Profile Photo Upload -->
                <div class="flex flex-col sm:flex-row sm:items-center gap-5 p-4 rounded-2xl bg-gray-50 border border-gray-200/80">
                    <div class="relative w-20 h-20 shrink-0">
                        <img id="previewAvatar"
                            src="{{ $avatarUrl ?? 'https://ui-avatars.com/api/?name=' . urlencode($currentName) . '&background=0284C7&color=fff&bold=true' }}"
                            alt="Profile Photo"
                            class="w-20 h-20 rounded-full object-cover border-2 border-brand-blue shadow-sm bg-white">
                    </div>

                    <div class="space-y-1.5 flex-1">
                        <label for="avatar" class="block text-xs font-bold text-gray-800 uppercase">
                            រូបភាពគណនី / Profile Photo
                        </label>
                        <p class="text-xs text-gray-500">គាំទ្រ JPG, JPEG, PNG, WEBP (ទំហំមិនលើស 2MB)</p>
                        <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png,image/webp"
                            onchange="previewUploadedAvatar(event)"
                            class="block w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-brand-blue file:text-white hover:file:bg-sky-600 cursor-pointer mt-2">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="block text-xs font-bold text-gray-700 uppercase mb-1.5">
                            ឈ្មោះគណនី / Full Name <span class="text-brand-red">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $currentName) }}" required
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-brand-blue focus:bg-white outline-none transition">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold text-gray-700 uppercase mb-1.5">
                            អ៊ីមែល / Email Address <span class="text-brand-red">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email', $currentEmail) }}" required
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-medium focus:ring-2 focus:ring-brand-blue focus:bg-white outline-none transition">
                    </div>
                </div>

                <div class="pt-2 border-t border-gray-100">
                    <p class="text-xs font-bold text-gray-500 uppercase mb-3">
                        ប្តូរពាក្យសម្ងាត់ថ្មី (ទុកទំនេរ បើមិនចង់ប្តូរ)
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="password" class="block text-xs font-bold text-gray-700 uppercase mb-1.5">
                                New Password
                            </label>
                            <input type="password" id="password" name="password" placeholder="••••••••"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-brand-blue focus:bg-white outline-none transition">
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold text-gray-700 uppercase mb-1.5">
                                Confirm New Password
                            </label>
                            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••"
                                class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-brand-blue focus:bg-white outline-none transition">
                        </div>
                    </div>
                </div>

                <div class="pt-4 flex items-center justify-end gap-3">
                    <a href="{{ route('home') }}" class="px-5 py-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold transition">
                        Cancel
                    </a>
                    <button type="submit" class="px-7 py-3 rounded-xl bg-brand-blue hover:bg-sky-600 text-white text-xs font-extrabold uppercase tracking-wider shadow-lg transition flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Save Changes</span>
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
        function previewUploadedAvatar(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('previewAvatar');
                if (preview) preview.src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    </script>
</body>
</html>