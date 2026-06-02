<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login – AS Maligai</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans min-h-screen flex items-center justify-center p-4">

<div class="bg-white rounded-3xl shadow-lg w-full max-w-sm p-8">

    {{-- Logo --}}
    <div class="flex flex-col items-center mb-8">
        <div class="w-16 h-16 bg-primary-dark rounded-2xl flex items-center justify-center mb-3 shadow-md">
            <span class="text-white font-extrabold text-2xl">AS</span>
        </div>
        <h1 class="text-primary-deeper font-extrabold text-xl">AS Maligai</h1>
        <p class="text-gray-400 text-sm mt-0.5">Admin Panel</p>
    </div>

    {{-- Error --}}
    @if($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-600 text-sm rounded-xl px-4 py-3 mb-4 font-medium">
        ⚠️ {{ $errors->first() }}
    </div>
    @endif

    {{-- Form --}}
    <form method="POST" action="{{ route('admin.login.post') }}">
        @csrf
        <div class="mb-5">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
            <input type="password" name="password" autofocus
                   placeholder="Enter admin password"
                   class="w-full border border-gray-200 rounded-2xl px-4 h-12 text-sm outline-none
                          focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all">
        </div>
        <button type="submit"
                class="w-full h-12 bg-primary-dark text-white font-bold rounded-2xl text-[15px]
                       hover:bg-primary transition-colors">
            Login →
        </button>
    </form>

    <p class="text-center text-xs text-gray-300 mt-6">AS Maligai · Uthangal, Cuddalore</p>
</div>

</body>
</html>
