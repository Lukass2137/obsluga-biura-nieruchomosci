document.getElementById('addPropertyForm').addEventListener('submit', function(e) {
    e.preventDefault();

    let form = this;
    let formData = new FormData(form);
    let submitBtn = document.getElementById('submitBtn');
    let messageDiv = document.getElementById('form-message');

    submitBtn.disabled = true;
    submitBtn.textContent = "Wysyłanie...";

    fetch('ajax/process_add_property.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            messageDiv.style.color = "green";
            messageDiv.textContent = data.message;
            form.reset();
        } else {
            messageDiv.style.color = "red";
            messageDiv.textContent = data.message;
        }
    })
    .catch(error => {
        messageDiv.style.color = "red";
        messageDiv.textContent = "Wystąpił błąd podczas wysyłania danych.";
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = "Dodaj ofertę";
    });
});