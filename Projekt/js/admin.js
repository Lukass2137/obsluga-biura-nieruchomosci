document.getElementById('addAgentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    fetch('ajax/add_agent.php', { method: 'POST', body: new FormData(this) })
    .then(res => res.json())
    .then(data => {
        let msg = document.getElementById('admin-msg');
        msg.textContent = data.message;
        msg.style.color = data.success ? "green" : "red";
        if (data.success) setTimeout(() => location.reload(), 1000);
    });
});

document.querySelectorAll('.del-user').forEach(btn => {
    btn.addEventListener('click', function() {
        if (confirm('Czy na pewno chcesz usunąć tego użytkownika?')) {
            let formData = new FormData();
            formData.append('id', this.dataset.id);
            fetch('ajax/delete_user.php', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if (data.success) location.reload();
            });
        }
    });
});