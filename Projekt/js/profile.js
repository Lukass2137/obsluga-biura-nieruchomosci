document.getElementById('passwordForm').addEventListener('submit', function(e) {
    e.preventDefault();
    let formData = new FormData(this);
    let btn = document.getElementById('pwdBtn');
    let msg = document.getElementById('pwd-message');
    
    btn.disabled = true;
    
    fetch('ajax/change_password.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        msg.style.color = data.success ? "green" : "red";
        msg.textContent = data.message;
        if (data.success) this.reset();
    })
    .finally(() => btn.disabled = false);
});