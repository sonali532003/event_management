<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Event Management') }}
        </h2>
    </x-slot>

    <div class="py-6 bg-gray-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Welcome Card --}}
            <div class="bg-white shadow-lg rounded-lg p-6">
                <h1 class="text-2xl font-bold text-gray-800">
                    Welcome, {{ $user->name }} 👋
                </h1>
                <p class="text-gray-600 mt-1">
                    Role: <span class="font-semibold capitalize">{{ $user->role }}</span> <br>
                    Manage and monitor your events easily from this dashboard.
                </p>
            </div>

            {{-- ADMIN DASHBOARD --}}
            @if($user->role === 'admin')
                {{-- Stats --}}
                <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                    <div class="bg-white p-6 rounded-xl shadow-md">
                        <h3 class="text-lg font-semibold text-gray-600">Total Events</h3>
                        <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $totalEvents }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-md">
                        <h3 class="text-lg font-semibold text-gray-600">Pending Events</h3>
                        <p class="text-3xl font-bold text-yellow-600 mt-2">{{ $pendingEvents->count() }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-md">
                        <h3 class="text-lg font-semibold text-gray-600">Approved Events</h3>
                        <p class="text-3xl font-bold text-green-600 mt-2">{{ $approvedEvents->count() }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-md">
                        <h3 class="text-lg font-semibold text-gray-600">Upcoming Events</h3>
                        <p class="text-3xl font-bold text-blue-600 mt-2">{{ $upcomingEvents->count() }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-md">
                        <h3 class="text-lg font-semibold text-gray-600">Completed Events</h3>
                        <p class="text-3xl font-bold text-gray-600 mt-2">{{ $completedEvents->count() }}</p>
                    </div>
                </div>

                {{-- Admin Event Tables --}}
                @foreach(['pending' => $pendingEvents, 'approved' => $approvedEvents, 'upcoming' => $upcomingEvents, 'completed' => $completedEvents] as $type => $eventsList)
                    @if($eventsList->count())
                        <div class="bg-white shadow-lg rounded-lg p-6 mt-6 overflow-x-auto">
                            <h2 class="text-xl font-bold mb-4">{{ ucfirst($type) }} Events</h2>
                            <table class="w-full border-collapse border border-gray-200 text-sm">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="border p-2">Name</th>
                                        <th class="border p-2">Address</th>
                                        <th class="border p-2">Contact</th>
                                        <th class="border p-2">Type</th>
                                        <th class="border p-2">Date</th>
                                        <th class="border p-2">End Date</th>
                                        <th class="border p-2">Time</th>
                                        <th class="border p-2">Location</th>
                                        <th class="border p-2">Payment</th>
                                        <th class="border p-2">Status</th>
                                        @if($type !== 'completed')
                                            <th class="border p-2 w-60">Action</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($eventsList as $event)
                                        <tr>
                                            <td class="border p-2">{{ $event->name }}</td>
                                            <td class="border p-2">{{ $event->address }}</td>
                                            <td class="border p-2">{{ $event->contact }}</td>
                                            <td class="border p-2">{{ $event->event_type }}</td>
                                            <td class="border p-2">{{ $event->event_date }}</td>
                                            <td class="border p-2">{{ $event->end_date }}</td>
                                            <td class="border p-2">{{ $event->event_time }}</td>
                                            <td class="border p-2">{{ $event->event_location }}</td>
                                            <td class="border p-2">₹{{ number_format($event->payment, 2) }}</td>
                                            <td class="border p-2">{{ ucfirst($event->status) }}</td>
                                            @if($type !== 'completed')
                                            <td class="border p-2">
                                                <div class="flex flex-wrap gap-2 justify-center">
                                                    <a href="{{ route('events.view', $event->id) }}"
                                                       class="px-3 py-1 bg-blue-500 text-black rounded hover:bg-blue-600">View</a>
                                                    @if($type === 'pending')
                                                        <form method="POST" action="{{ route('events.approve', $event->id) }}">
                                                            @csrf
                                                            <button class="px-3 py-1 bg-green-500 text-black rounded hover:bg-green-600">Approve</button>
                                                        </form>
                                                    @endif
                                                    <form method="POST" action="{{ route('events.destroy', $event->id) }}">
                                                        @csrf @method('DELETE')
                                                        <button class="px-3 py-1 bg-red-500 text-black rounded hover:bg-red-600">Delete</button>
                                                    </form>
                                                </div>
                                            </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                @endforeach
            @endif

            {{-- USER DASHBOARD --}}
            @if($user->role === 'user')
                <div class="bg-white shadow-lg rounded-lg p-6 overflow-x-auto">
                    <h2 class="text-xl font-bold mb-4">Your Events</h2>

                    @if ($events->count())
                        <table class="w-full border-collapse border border-gray-200 text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border p-2">Name</th>
                                    <th class="border p-2">Address</th>
                                    <th class="border p-2">Contact</th>
                                    <th class="border p-2">Type</th>
                                    <th class="border p-2">Date</th>
                                    <th class="border p-2">End Date</th>
                                    <th class="border p-2">Time</th>
                                    <th class="border p-2">Location</th>
                                    <th class="border p-2">Payment</th>
                                    <th class="border p-2">Status</th>
                                    <th class="border p-2 w-48">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($events as $event)
                                    <tr>
                                        <td class="border p-2">{{ $event->name }}</td>
                                        <td class="border p-2">{{ $event->address }}</td>
                                        <td class="border p-2">{{ $event->contact }}</td>
                                        <td class="border p-2">{{ $event->event_type }}</td>
                                        <td class="border p-2">{{ $event->event_date }}</td>
                                        <td class="border p-2">{{ $event->end_date }}</td>
                                        <td class="border p-2">{{ $event->event_time }}</td>
                                        <td class="border p-2">{{ $event->event_location }}</td>
                                        <td class="border p-2">₹{{ number_format($event->payment, 2) }}</td>
                                        <td class="border p-2">
                                            <span class="px-2 py-1 text-xs rounded 
                                                {{ $event->status === 'approved' ? 'bg-green-200 text-green-800' : 'bg-yellow-200 text-yellow-800' }}">
                                                {{ ucfirst($event->status) }}
                                            </span>
                                        </td>
                                        <td class="border p-2">
                                            <div class="flex flex-wrap gap-2 justify-center">
                                                <a href="{{ route('events.edit', $event->id) }}"
                                                   class="px-3 py-1 bg-indigo-500 text-black rounded hover:bg-indigo-600">Edit</a>
                                                <a href="{{ route('events.view', $event->id) }}"
                                                   class="px-3 py-1 bg-blue-500 text-black rounded hover:bg-blue-600">View</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-gray-600">You haven't submitted any events yet.</p>
                    @endif
                </div>

                {{-- Submit New Event --}}
                <div class="bg-white shadow-lg rounded-lg p-6 mt-6">
                    <h2 class="text-xl font-bold mb-4">Submit a New Event</h2>
                    <form method="POST" action="{{ route('events.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @csrf
                        <div>
                            <label class="block font-semibold">Name</label>
                            <input type="text" name="name" class="w-full border rounded px-3 py-2" required>
                        </div>
                        <div>
                            <label class="block font-semibold">Address</label>
                            <input type="text" name="address" class="w-full border rounded px-3 py-2" required>
                        </div>
                        <div>
                            <label class="block font-semibold">Contact</label>
                            <input type="text" name="contact" class="w-full border rounded px-3 py-2" required>
                        </div>
                        <div>
                            <label class="block font-semibold">Event Type</label>
                            <select id="event_type" name="event_type" class="w-full border rounded px-3 py-2" required>
                                <option value="">-- Select Event Type --</option>
                                @php
                                    $types = [
                                        'Birthday Party','Wedding','Anniversary Celebration','Baby Shower','Graduation Party','Family Reunion',
                                        'Conference','Seminar','Workshop','Webinar','Training Session','Product Launch','Networking Event','Board Meeting',
                                        'Music Concert','Dance Performance','Theater / Play','Art Exhibition','Film Screening','Comedy Show',
                                        'Marathon / Run','Sports Tournament','Yoga / Fitness Workshop','Cycling Event','Adventure / Trekking Event',
                                        'Festival','Fair / Carnival','Cultural Celebration','Charity Event / Fundraiser','Religious Event','Community Meetup',
                                        'Hackathon','Tech Meetup','Science Fair','Coding Bootcamp','E-learning Session',
                                        'Trade Show / Exhibition','Market / Flea Market',
                                    ];
                                @endphp

                                @foreach ($types as $type)
                                    <option value="{{ $type }}" {{ old('event_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block font-semibold">Event Date</label>
                            <input type="date" name="event_date" class="w-full border rounded px-3 py-2" required>
                        </div>

                        <div>
                            <label class="block font-semibold">End Date</label>
                            <input type="date" name="end_date" class="w-full border rounded px-3 py-2" required>
                        </div>

                        <div>
                            <label class="block font-semibold">Time</label>
                            <input type="time" name="event_time" class="w-full border rounded px-3 py-2" required>
                        </div>

                        <div>
                            <label class="block font-semibold">Event Location</label>
                            <input type="text" name="event_location" class="w-full border rounded px-3 py-2" required>
                        </div>

                        <div>
                            <label class="block font-semibold">Payment</label>
                            <input type="number" name="payment" class="w-full border rounded px-3 py-2" min="0" required>
                        </div>

                        <div class="md:col-span-2">
                            <button type="submit" class="bg-indigo-600 text-black px-4 py-2 rounded hover:bg-indigo-700">
                                Submit Event
                            </button>
                        </div>
                    </form>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
