<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-image: url('---');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 0;
        }

        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 400px;
        }

        .card-animation {
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .input-focus-glow:focus {
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.1);
            border-color: #ddd;
        }

        .button-animation {
            transition: all 0.3s ease;
        }
        
        .button-animation:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .button-animation:active {
            transform: translateY(0);
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">
    <div class="bg-white rounded-xl shadow-lg p-8 card-animation login-container">
        <!-- Logo Section -->
        <div class="flex justify-center mb-6">
            <img 
                src="/images/logo.png" 
                alt="Images"
                class="h-20 md:h-24 lg:h-28 w-auto object-contain"
            >
        </div>


        <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">Admin Absensi</h2>
        <p class="text-center text-gray-600 mb-6">Login untuk masuk ke sistem</p>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                <ul class="list-disc list-inside space-y-1 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none input-focus-glow text-gray-800 placeholder-gray-400">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none input-focus-glow text-gray-800 placeholder-gray-400">
            </div>

            <button type="submit" class="w-full bg-gray-800 hover:bg-gray-700 text-white py-2.5 rounded-lg font-medium button-animation mt-4">
                Masuk
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-gray-600">
            Belum punya akun? <a href="{{ route('admin.register') }}" class="text-gray-800 font-medium hover:underline">Daftar di sini</a>
        </div>
    </div>
</body>
</html>