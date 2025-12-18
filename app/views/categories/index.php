<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Kategorien</title>

    <!-- Load main stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Main content container -->
<div class="page-container">

    <!-- Page title -->
    <h1>Kategorien</h1>

    <!-- Form to add new category -->
    <div class="form-box">
        <!-- Category name input -->
        <input type="text" id="name" placeholder="Name">

        <!-- Save button -->
        <button onclick="addCategory()">Speichern</button>
    </div>

    <!-- Categories table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Aktionen</th>
            </tr>
        </thead>
        <tbody id="category-body">
            <!-- Loading message -->
            <tr><td colspan="3">Lade...</td></tr>
        </tbody>
    </table>

</div>

<script>
/* API endpoint for categories */
const API_URL = '?controller=categories&action=api';

/* Load categories from API */
async function loadCategories() {
    const res = await fetch(API_URL);
    const json = await res.json();

    const tbody = document.getElementById('category-body');
    tbody.innerHTML = '';

    // Show message if no categories exist
    if (!json.data.length) {
        tbody.innerHTML = '<tr><td colspan="3">Keine Kategorien</td></tr>';
        return;
    }

    // Create table rows
    json.data.forEach(c => {
        tbody.innerHTML += `
            <tr>
                <td>${c.id}</td>
                <td>${c.name}</td>
                <td>
                    <!-- Edit button -->
                    <button class="action-btn edit"
                        onclick="editCategory(${c.id}, '${c.name}')">Bearbeiten</button>

                    <!-- Delete button -->
                    <button class="action-btn delete"
                        onclick="deleteCategory(${c.id})">Löschen</button>
                </td>
            </tr>
        `;
    });
}

/* Add new category */
async function addCategory() {
    const name = document.getElementById('name').value;

    // Check input
    if (!name) {
        alert('Name required');
        return;
    }

    await fetch('?controller=categories&action=store', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ name })
    });

    // Clear input and reload list
    document.getElementById('name').value = '';
    loadCategories();
}

/* Edit existing category */
async function editCategory(id, name) {
    const newName = prompt('New name:', name);
    if (!newName) return;

    await fetch('?controller=categories&action=update', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id, name: newName })
    });

    loadCategories();
}

/* Delete category */
async function deleteCategory(id) {
    if (!confirm('Delete category?')) return;

    await fetch('?controller=categories&action=delete', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id })
    });

    loadCategories();
}

/* Load categories on page load */
loadCategories();
</script>

</body>
</html>