<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-sm">
        <div class="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="font-semibold text-xl">Calendar App</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <img src="{{ auth()->user()->avatar }}" alt="Avatar" class="rounded-full w-8 h-8">
                    <span>{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-800">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="mx-auto sm:px-6 lg:px-8 py-6 max-w-7xl">
        <div class="bg-white shadow-sm p-6 sm:rounded-lg overflow-hidden">
            <h2 class="mb-4 font-bold text-2xl">Welcome, {{ auth()->user()->name }}!</h2>
            <p class="mb-4 text-gray-600">Your Google Calendar is now connected.</p>
            
            <a href="{{ route('calendar.index') }}" 
               class="inline-block bg-blue-500 hover:bg-blue-700 px-4 py-2 rounded font-bold text-white">
                Manage Calendar Events
            </a>
        </div>
    </div>
</body>
</html>