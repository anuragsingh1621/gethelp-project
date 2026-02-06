<h2>🚨 Emergency Alert</h2>

<p>User <strong>{{ $user->name }}</strong> ({{ $user->vehicle_no }}, {{ $user->phone }}) 
needs assistance!</p>

<p>Helper Contact: {{ $user->helper_phone }}</p>

<p><strong>Uploaded Image:</strong></p>
@if($photoPath)
    <img src="{{ asset('storage/' . $photoPath) }}" alt="Emergency Image" style="max-width: 300px;">
@endif
