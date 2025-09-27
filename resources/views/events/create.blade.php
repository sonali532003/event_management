@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Submit a New Event</h2>
    <div class="card shadow-sm p-4">
        @if ($errors->any())
            <div class="alert alert-danger mb-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('events.store') }}">
            @csrf
            <div class="row g-3">

                <!-- Name -->
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                </div>

                <!-- Address -->
                <div class="col-md-6">
                    <label class="form-label">Address</label>
                    <input type="text" name="address" value="{{ old('address') }}" class="form-control" required>
                </div>

                <!-- Contact -->
                <div class="col-md-6">
                    <label class="form-label">Contact</label>
                    <input type="text" name="contact" value="{{ old('contact') }}" class="form-control" required>
                </div>

                <!-- Event Type -->
                <div class="col-md-6">
                    <label class="form-label">Event Type</label>
                    <select id="event_type" name="event_type" class="form-select" required>
                        <option value="">-- Select Event Type --</option>
                        @php
                            $types = [
                                // 🎉 Social Events
                                'Birthday Party','Wedding','Anniversary Celebration','Baby Shower','Graduation Party','Family Reunion',
                                // 💼 Corporate
                                'Conference','Seminar','Workshop','Webinar','Training Session','Product Launch','Networking Event','Board Meeting',
                                // 🎵 Entertainment / Arts
                                'Music Concert','Dance Performance','Theater / Play','Art Exhibition','Film Screening','Comedy Show',
                                // 🏃 Sports & Fitness
                                'Marathon / Run','Sports Tournament','Yoga / Fitness Workshop','Cycling Event','Adventure / Trekking Event',
                                // 🏛 Cultural / Community
                                'Festival','Fair / Carnival','Cultural Celebration','Charity Event / Fundraiser','Religious Event','Community Meetup',
                                // 💻 Tech / Education
                                'Hackathon','Tech Meetup','Science Fair','Coding Bootcamp','E-learning Session',
                                // 🛍 Other
                                'Trade Show / Exhibition','Market / Flea Market',
                            ];
                        @endphp

                        @foreach ($types as $type)
                            <option value="{{ $type }}" {{ old('event_type') == $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach

                        {{-- Other option --}}
                        <option value="Other" {{ old('event_type') == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>

                    {{-- custom input: show if old value is Other or if custom_event_type present --}}
                    <input
                        type="text"
                        name="custom_event_type"
                        id="custom_event_type"
                        class="form-control mt-2"
                        placeholder="Enter your event type"
                        value="{{ old('custom_event_type') }}"
                        style="{{ (old('event_type') == 'Other' || old('custom_event_type')) ? '' : 'display:none;' }}"
                    >
                </div>

                <!-- Event Date -->
                <div class="col-md-6">
                    <label class="form-label">Event Date</label>
                    <input type="date" name="event_date" value="{{ old('event_date') }}" class="form-control" required>
                </div>
                <!-- Event End Date -->
                <div class="col-md-6">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" value="{{ old('end_date') }}" class="form-control" required>
                </div>


                <!-- Event Time -->
                <div class="col-md-6">
                    <label class="form-label">Event Time</label>
                    <div class="d-flex gap-2">
                        <input type="time" id="start_time" class="form-control" required>
                        <span class="px-2 pt-2">to</span>
                        <input type="time" id="end_time" class="form-control" required>
                    </div>
                    <input type="hidden" name="event_time" id="event_time" value="{{ old('event_time') }}">
                </div>

                <!-- Location -->
                <div class="col-md-6">
                    <label class="form-label">Location</label>
                    <input type="text" name="event_location" value="{{ old('event_location') }}" class="form-control" required>
                </div>

                <!-- Payment -->
                <div class="col-md-6">
                    <label class="form-label">Payment</label>
                    <input type="number" step="0.01" name="payment" value="{{ old('payment') }}" class="form-control">
                </div>

            </div>

            <button type="submit" class="btn btn-primary mt-4">Submit Event</button>
        </form>
    </div>
</div>

<!-- Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const start = document.getElementById('start_time');
    const end = document.getElementById('end_time');
    const eventTime = document.getElementById('event_time');
    const eventTypeSelect = document.getElementById('event_type');
    const customEventInput = document.getElementById('custom_event_type');

    // If you previously saved event_time (old value), try to split into start/end (optional)
    // If old value like "07:00 PM - 09:00 PM" exists in hidden input, you could parse it here.
    // For simplicity we leave start/end empty and only set hidden field when user picks times.

    function formatTimeToAMPM(timeStr) {
        let [hour, minute] = timeStr.split(':');
        hour = parseInt(hour);
        const ampm = hour >= 12 ? 'PM' : 'AM';
        hour = hour % 12 || 12;
        return `${hour.toString().padStart(2,'0')}:${minute} ${ampm}`;
    }

    function updateEventTime() {
        if (start.value && end.value) {
            eventTime.value = `${formatTimeToAMPM(start.value)} - ${formatTimeToAMPM(end.value)}`;
        }
    }

    start.addEventListener('input', updateEventTime);
    end.addEventListener('input', updateEventTime);

    // Toggle custom input visibility & required
    function toggleCustomEvent() {
        if (!eventTypeSelect) return;
        if (eventTypeSelect.value === 'Other') {
            customEventInput.style.display = 'block';
            customEventInput.required = true;
        } else {
            customEventInput.style.display = 'none';
            customEventInput.required = false;
        }
    }

    // init on load (in case old values present)
    toggleCustomEvent();

    // listen changes
    eventTypeSelect.addEventListener('change', toggleCustomEvent);

    // Debug: if dropdown "not working" open console and look for errors
    if (!eventTypeSelect) {
        console.error('event_type select not found in DOM');
    }
});
</script>
@endsection
