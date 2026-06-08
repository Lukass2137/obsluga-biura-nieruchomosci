document.getElementById('bookingForm').addEventListener('submit', function(e) {
    e.preventDefault();

    let formData = new FormData(this);
    let bookBtn = document.getElementById('bookBtn');
    let messageDiv = document.getElementById('booking-message');

    bookBtn.disabled = true;
    bookBtn.textContent = "Rezerwowanie...";

    fetch('ajax/process_booking.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            messageDiv.style.color = "green";
            messageDiv.textContent = data.message;
            this.reset();
        } else {
            messageDiv.style.color = "red";
            messageDiv.textContent = data.message;
        }
    })
    .catch(error => {
        messageDiv.style.color = "red";
        messageDiv.textContent = "Błąd połączenia z serwerem.";
    })
    .finally(() => {
        bookBtn.disabled = false;
        bookBtn.textContent = "Zarezerwuj termin";
    });
});