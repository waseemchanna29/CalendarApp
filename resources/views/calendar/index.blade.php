<!DOCTYPE html>
<html>
<head>
    <title>Calendar Events</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-sm">
        <div class="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('dashboard') }}" class="font-semibold text-xl">Calendar App</a>
                </div>
                <div class="flex items-center space-x-4">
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
        @if(session('success'))
            <div class="bg-green-100 mb-4 px-4 py-3 border border-green-400 rounded text-green-700">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 mb-4 px-4 py-3 border border-red-400 rounded text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <div class="gap-6 grid grid-cols-1 md:grid-cols-2">
            <!-- Create Event Form -->
            <div class="bg-white shadow p-6 rounded-lg">
                <h2 class="mb-4 font-bold text-2xl">Create New Event</h2>
                
                <form method="POST" action="{{ route('calendar.store') }}">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block mb-2 font-bold text-gray-700 text-sm">Event Title</label>
                        <input type="text" name="summary" required
                               class="shadow px-3 py-2 border rounded w-full text-gray-700 appearance-none">
                    </div>

                    <div class="mb-4">
                        <label class="block mb-2 font-bold text-gray-700 text-sm">Description</label>
                        <textarea name="description" rows="3"
                                  class="shadow px-3 py-2 border rounded w-full text-gray-700 appearance-none"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block mb-2 font-bold text-gray-700 text-sm">Start Date & Time</label>
                        <input type="datetime-local" name="start_datetime" required
                               class="shadow px-3 py-2 border rounded w-full text-gray-700 appearance-none">
                    </div>

                    <div class="mb-4">
                        <label class="block mb-2 font-bold text-gray-700 text-sm">End Date & Time</label>
                        <input type="datetime-local" name="end_datetime" required
                               class="shadow px-3 py-2 border rounded w-full text-gray-700 appearance-none">
                    </div>

                    <button type="submit" 
                            class="bg-blue-500 hover:bg-blue-700 px-4 py-2 rounded w-full font-bold text-white">
                        Create Event
                    </button>
                </form>
            </div>

            <!-- Upcoming Events -->
            <div class="bg-white shadow p-6 rounded-lg">
                <h2 class="mb-4 font-bold text-2xl">Upcoming Events</h2>
                
                @if(count($events) > 0)
                    <div class="space-y-4">
                        @foreach($events as $event)
                            <div class="py-2 pl-4 border-blue-500 border-l-4">
                                <h3 class="font-semibold">{{ $event->getSummary() }}</h3>
                                <p class="text-gray-600 text-sm">
                                    {{ \Carbon\Carbon::parse($event->getStart()->dateTime ?? $event->getStart()->date)->format('M d, Y h:i A') }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500">No upcoming events</p>
                @endif
            </div>
        </div>
    </div>
</body>
</html>