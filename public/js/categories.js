// Run code after the page is fully loaded
document.addEventListener('DOMContentLoaded', () => {

    // Request categories from API
    fetch('https://campus.csbe.ch/uek294/api/v1/public/categories')

        // Convert response to JSON
        .then(res => res.json())

        // Handle received categories
        .then(categories => {
            const list = document.getElementById('categoryList');
            list.innerHTML = '';

            // Show message if no categories exist
            if (!categories.length) {
                list.innerHTML = '<li>Keine Kategorien gefunden</li>';
                return;
            }

            // Create list items for each category
            categories.forEach(c => {
                const li = document.createElement('li');
                li.textContent = c.name;
                list.appendChild(li);
            });
        })

        // Handle errors
        .catch(() => {
            document.getElementById('categoryList').innerHTML =
                '<li>Fehler beim Laden</li>';
        });
});