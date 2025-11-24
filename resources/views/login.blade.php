<!-- resources/views/auth/login.blade.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-sm bg-white shadow-xl rounded-2xl p-6">
        <h2 class="text-2xl font-bold text-center mb-6">Login Absensi</h2>

        <!-- FORM LOGIN -->
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <label class="block mb-1 font-semibold">Email</label>
                <input type="email" name="email" required autofocus
                    class="w-full border rounded-lg px-3 py-2 focus:ring focus:border-blue-400" />
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label class="block mb-1 font-semibold">Password</label>
                <input type="password" name="password" required
                    class="w-full border rounded-lg px-3 py-2 focus:ring focus:border-blue-400" />
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center gap-2">
                <input type="checkbox" name="remember" class="h-4 w-4" />
                <label class="text-sm">Ingat saya</label>
            </div>

            <button type="submit"
                class="w-full bg-blue-600 text-white rounded-lg py-2 font-semibold hover:bg-blue-700 transition">
                Login
            </button>
        </form>


    </div>
</body>

</html>
