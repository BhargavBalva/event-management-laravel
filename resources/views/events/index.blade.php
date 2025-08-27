<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            All Events
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        @foreach($events as $event)
            <div class="bg-white shadow rounded-lg p-4 mb-4">
                <h3 class="text-lg font-semibold">{{ $event->title }}</h3>
                <p class="text-gray-600">{{ $event->description }}</p>
                <p class="text-sm text-gray-500">
                    {{ \Carbon\Carbon::parse($event->start_date)->format('d M, Y h:i A') }} → 
                    {{ \Carbon\Carbon::parse($event->end_date)->format('d M, Y h:i A') }}
                </p>

                @if($event->users->isNotEmpty())
                    <span class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded mt-2">
                        Registered
                    </span>
                @else
                    <form action="{{ route('user.events.register', $event->id) }}" method="POST" class="mt-2">
                        @csrf
                        <button class="bg-blue-600 text-white px-3 py-1 rounded">Register</button>
                    </form>
                @endif
            </div>
        @endforeach

        <div class="mt-4">
            {{ $events->links() }}
        </div>
    </div>
</x-app-layout>
