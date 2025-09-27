<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Edit Event') }}
        </h2>
    </x-slot>

    <div class="py-6 bg-gray-100">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-lg p-6">

                {{-- Display validation errors --}}
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-300 rounded text-red-700">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('events.update', $event->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold mb-1">Name</label>
                            <input type="text" name="name" value="{{ old('name', $event->name) }}" class="w-full border rounded px-3 py-2" required>
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Address</label>
                            <input type="text" name="address" value="{{ old('address', $event->address) }}" class="w-full border rounded px-3 py-2" required>
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Contact</label>
                            <input type="text" name="contact" value="{{ old('contact', $event->contact) }}" class="w-full border rounded px-3 py-2" required>
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Event Type</label>
                            <select name="event_type" class="w-full border rounded px-3 py-2" required>
                                <option value="">-- Select Event Type --</option>
                                <option value="Conference" {{ old('event_type', $event->event_type) === 'Conference' ? 'selected' : '' }}>Conference</option>
                                <option value="Workshop" {{ old('event_type', $event->event_type) === 'Workshop' ? 'selected' : '' }}>Workshop</option>
                                <option value="Seminar" {{ old('event_type', $event->event_type) === 'Seminar' ? 'selected' : '' }}>Seminar</option>
                                <option value="Webinar" {{ old('event_type', $event->event_type) === 'Webinar' ? 'selected' : '' }}>Webinar</option>
                                <option value="Festival" {{ old('event_type', $event->event_type) === 'Festival' ? 'selected' : '' }}>Festival</option>
                                <option value="Sports" {{ old('event_type', $event->event_type) === 'Sports' ? 'selected' : '' }}>Sports</option>
                                <option value="Concert" {{ old('event_type', $event->event_type) === 'Concert' ? 'selected' : '' }}>Concert</option>
                                <option value="Exhibition" {{ old('event_type', $event->event_type) === 'Exhibition' ? 'selected' : '' }}>Exhibition</option>
                            </select>
                        </div>

                         <!-- Event Date -->
                        <div>
                            <label class="block font-semibold mb-1">Event Date</label>
                            <input type="date" name="event_date" value="{{ old('event_date', $event->event_date) }}" class="w-full border rounded px-3 py-2" required>
                        </div>

                        <!-- End Date -->
                        <div>
                            <label class="block font-semibold mb-1">End Date</label>
                            <input type="date" name="end_date" value="{{ old('end_date', $event->end_date) }}" class="w-full border rounded px-3 py-2" required>
                        </div>
                        
                        <div>
                            <label class="block font-semibold mb-1">Time</label>
                            <input type="time" name="event_time" value="{{ old('event_time', $event->event_time) }}" class="w-full border rounded px-3 py-2" required>
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Event Location</label>
                            <input type="text" name="event_location" value="{{ old('event_location', $event->event_location) }}" class="w-full border rounded px-3 py-2" required>
                        </div>

                        <div>
                            <label class="block font-semibold mb-1">Payment</label>
                            <input type="number" name="payment" value="{{ old('payment', $event->payment) }}" min="0" class="w-full border rounded px-3 py-2" required>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center gap-2">
                        <button type="submit" class="bg-indigo-600 text-black px-4 py-2 rounded hover:bg-indigo-700">
                            Update Event
                        </button>
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-300 text-gray-800 rounded hover:bg-gray-400">
                            Cancel
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
