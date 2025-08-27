<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-pink-600 leading-tight">
            Events
        </h2>
    </x-slot>

    <div class="py-6 bg-pink-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Add Event Button -->
            <div class="flex justify-end mb-4">
                <a href="{{ route('admin.events.create') }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow-md transition duration-200">
                   + Add Event
                </a>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-3 rounded-lg mb-4 shadow">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Events Table -->
            <div class="bg-white shadow-lg rounded-2xl border border-pink-200 overflow-x-auto">
                <table class="min-w-full table-auto divide-y divide-gray-200">
                    <thead class="bg-pink-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-pink-700">Title</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-pink-700">Location</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-pink-700">Start Date</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-pink-700">End Date</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold text-pink-700">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($events as $event)
                            <tr class="hover:bg-pink-50 transition">
                                <td class="px-6 py-4 text-gray-800 font-medium">{{ $event->title }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ $event->location }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ \Carbon\Carbon::parse($event->start_date)->format('d M, Y h:i A') }}</td>
                                <td class="px-6 py-4 text-gray-600">{{ \Carbon\Carbon::parse($event->end_date)->format('d M, Y h:i A') }}</td>
                                <td class="px-6 py-4 space-x-2">
                                    <a href="{{ route('admin.events.edit', $event->id) }}" 
                                       class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-lg shadow-sm transition duration-200">
                                       Edit
                                    </a>
                                    <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button onclick="return confirm('Delete this event?')" 
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg shadow-sm transition duration-200">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="mt-4 px-6 py-3 bg-pink-50 rounded-b-2xl">
                    {{ $events->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
