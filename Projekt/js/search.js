const searchForm = document.getElementById('searchForm');
const resultsContainer = document.getElementById('results');

function fetchResults() {
    const formData = new FormData(searchForm);
    const params = new URLSearchParams(formData).toString();

    fetch('ajax/search_properties.php?' + params)
        .then(response => response.text())
        .then(html => {
            resultsContainer.innerHTML = html;
        })
        .catch(error => {
            resultsContainer.innerHTML = '<p style="color:red;">Wystąpił błąd podczas ładowania ofert.</p>';
        });
}

searchForm.addEventListener('input', fetchResults);
document.addEventListener('DOMContentLoaded', fetchResults);