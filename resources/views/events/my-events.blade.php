<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Events
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if($events->count())
                @foreach($events as $event)
                    <div class="bg-white shadow rounded-lg p-4 mb-4">
                        <h3 class="text-lg font-semibold">{{ $event->title }}</h3>
                        <p class="text-gray-600">{{ $event->description }}</p>
                        <p class="text-sm text-gray-500">
                            {{ $event->start_date }} → {{ $event->end_date }}
                        </p>
                    </div>
                @endforeach
                {{ $events->links() }}
            @else
                <p>You have not registered for any events yet.</p>
            @endif
        </div>
    </div>
</x-app-layout>
