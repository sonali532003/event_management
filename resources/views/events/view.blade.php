<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Event Details') }}
        </h2>
    </x-slot>

    <div class="py-6 bg-gray-100">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div id="event-card-{{ $event->id }}" class="bg-white shadow-lg rounded-lg p-6">

                {{-- User Avatar and Name --}}
                <div class="flex items-center gap-4 mb-6">
                    @php
                        $avatarUrl = $event->user->avatar ?? asset('https://e7.pngegg.com/pngimages/84/165/png-clipart-united-states-avatar-organization-information-user-avatar-service-computer-wallpaper-thumbnail.png');
                    @endphp
                    <img src="{{ $avatarUrl }}" alt="User Avatar" class="w-16 h-16 rounded-full object-cover border-2 border-gray-300">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $event->user->name }}</p>
                        <p class="text-gray-600 text-sm capitalize">{{ $event->user->role }}</p>
                    </div>
                </div>

                {{-- Event Title --}}
                <h1 class="text-3xl font-bold mb-6 text-gray-800">{{ $event->name }}</h1>

                {{-- Event Info --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-gray-700">
                    <p><strong>Address:</strong> {{ $event->address }}</p>
                    <p><strong>Contact:</strong> {{ $event->contact }}</p>
                    <p><strong>Type:</strong> {{ $event->event_type }}</p>
                    <p><strong>Date:</strong> {{ $event->event_date }}</p>
                    <p><strong>End Date:</strong> {{ $event->end_date }}</p>
                    <p><strong>Time:</strong> {{ $event->event_time }}</p>
                    <p><strong>Location:</strong> {{ $event->event_location }}</p>
                    <p><strong>Payment:</strong> ₹{{ number_format($event->payment, 2) }}</p>
                    <p>
                        <strong>Status:</strong>
                        <span class="px-2 py-1 rounded text-sm font-semibold
                            {{ $event->status === 'approved' ? 'bg-green-200 text-green-800' : 'bg-yellow-200 text-yellow-800' }}">
                            {{ ucfirst($event->status) }}
                        </span>
                    </p>
                </div>

                {{-- Actions --}}
                <div class="mt-6 flex flex-wrap gap-4">
                    {{-- Approve Button --}}
                    @if(Auth::user()->role === 'admin' && $event->status === 'pending')
                        <form method="POST" action="{{ route('events.approve', $event->id) }}">
                            @csrf
                            <button type="submit" class="px-5 py-2 bg-green-600 text-black rounded-lg hover:bg-green-700 shadow font-semibold">
                                ✅ Approve
                            </button>
                        </form>
                    @endif

                    {{-- Edit Button --}}
                    @if(Auth::user()->role === 'admin' || (Auth::user()->role === 'user' && $event->user_id === Auth::id()))
                        <a href="{{ route('events.edit', $event->id) }}" 
                           class="px-5 py-2 bg-blue-600 text-black rounded-lg hover:bg-blue-700 shadow font-semibold">
                            ✏️ Edit
                        </a>
                    @endif
                </div>

                {{-- Back Button --}}
                <div class="mt-6">
                    <a href="{{ route('dashboard') }}" 
                       class="inline-block px-5 py-2 bg-gray-300 rounded-lg hover:bg-gray-400 text-gray-800 shadow font-semibold">
                        ⬅ Back to Dashboard
                    </a>
                </div>

            </div>
        </div>
    </div>

    {{-- AJAX Delete Script --}}
    <script>
        function deleteEvent(id) {
            if(!confirm('Are you sure you want to delete this event?')) return;

            fetch(`/events/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success){
                    document.getElementById('event-card-'+id).remove();
                    alert('Event deleted successfully!');
                    window.location.href = "{{ route('dashboard') }}";
                }
            })
            .catch(err => console.error(err));
        }
    </script>
</x-app-layout>
