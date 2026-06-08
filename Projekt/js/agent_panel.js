document.querySelectorAll('.change-status').forEach(button => {
    button.addEventListener('click', function() {
        const propertyId = this.getAttribute('data-id');
        const newStatus = this.getAttribute('data-status');
        const messageDiv = document.getElementById('message');

        fetch('ajax/change_status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `property_id=${propertyId}&new_status=${newStatus}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                messageDiv.style.color = "green";
                messageDiv.textContent = data.message;
                
                const row = document.getElementById(`row-${propertyId}`);
                const statusCell = row.querySelector('.status-cell');
                const actionCell = row.querySelector('.action-cell');
                
                if (newStatus == 2) {
                    statusCell.textContent = 'zaakceptowana';
                    actionCell.innerHTML = `<button class="btn change-status" data-id="${propertyId}" data-status="4" style="background: #475569; padding: 0.3rem 0.6rem; font-size: 0.9rem;">Oznacz jako sprzedane</button>`;
                    location.reload(); 
                } else if (newStatus == 3) {
                    statusCell.textContent = 'odrzucona';
                    actionCell.innerHTML = '';
                } else if (newStatus == 4) {
                    statusCell.textContent = 'sprzedana';
                    actionCell.innerHTML = '';
                }
            } else {
                messageDiv.style.color = "red";
                messageDiv.textContent = data.message;
            }
        })
        .catch(error => {
            messageDiv.style.color = "red";
            messageDiv.textContent = "Wystąpił błąd podczas połączenia z serwerem.";
        });
    });
});