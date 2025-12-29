<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded shadow w-full max-w-md text-center">
            <h1 class="text-2xl font-bold mb-4">Admin Dashboard</h1>

            <p class="mb-6">
                Selamat datang, <strong>{{ auth()->user()->name }}</strong>
            </p>

            <p class="text-sm text-gray-600 mb-6">
                Role: Admin
            </p>

            <!-- LOGOUT -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600"
                >
                    Logout
                </button>
            </form>
        </div>
    </div>

</body>
</html>
