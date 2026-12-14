<form id="bookingForm">
    @csrf
    <input type="text" name="full_name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="phone" placeholder="Phone" required>
    <input type="text" name="organization" placeholder="Organization (Optional)">
    
    <select name="service_interested_in">
        <option value="Workplace mental well-being">Workplace mental well-being</option>
        <option value="Psychosocial support">Psychosocial support</option>
        <!-- etc... -->
    </select>

    <input type="date" name="preferred_date">
    <textarea name="message" placeholder="How can we help?"></textarea>
    
    <button type="submit" id="submitBtn">Submit Booking</button>
</form>

<script>
document.getElementById('bookingForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerText = 'Submitting...';

    fetch('{{ route("bookings.store") }}', {
        method: 'POST',
        body: new FormData(this),
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert(data.message); // Replace with a nice UI toast
            this.reset();
        } else {
            alert(data.message);
        }
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerText = 'Submit Booking';
    });
});
</script>