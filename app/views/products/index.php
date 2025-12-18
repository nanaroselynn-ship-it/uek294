<?php require BASE_PATH . '/app/views/layout/header.php'; ?>

<!-- Main page container -->
<div class="page-container">

    <!-- Page title -->
    <h1>Produkte</h1>

    <!-- Product form -->
    <div class="form-box">
        <!-- Product name input -->
        <input type="text" id="name" placeholder="Name">

        <!-- Product price input -->
        <input type="number" id="price" placeholder="Preis">

        <!-- Save button -->
        <button onclick="addProduct()">Speichern</button>
    </div>

    <!-- Product table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Preis</th>
                <th>Aktionen</th>
            </tr>
        </thead>

        <!-- Table body filled by JavaScript -->
        <tbody id="product-body">
            <tr><td colspan="4">Lade...</td></tr>
        </tbody>
    </table>

</div>

<script>
// API endpoint
const API_URL = '?controller=products&action=api';

// Load products from API
async function loadProducts() {
    const res = await fetch(API_URL);
    const json = await res.json();

    const tbody = document.getElementById('product-body');
    tbody.innerHTML = '';

    // Show message if no products exist
    if (!json.data || json.data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4">Keine Produkte</td></tr>';
        return;
    }

    // Render products in table
    json.data.forEach(p => {
        tbody.innerHTML += `
            <tr>
                <td>${p.id}</td>
                <td>${p.name}</td>
                <td>${p.price}</td>
                <td>
                    <!-- Edit button -->
                    <button class="action-btn edit"
                        onclick="editProduct(${p.id}, '${p.name}', ${p.price})">
                        Bearbeiten
                    </button>

                    <!-- Delete button -->
                    <button class="action-btn delete"
                        onclick="deleteProduct(${p.id})">
                        Löschen
                    </button>
                </td>
            </tr>
        `;
    });
}

// Add new product
async function addProduct() {
    const name = document.getElementById('name').value;
    const price = document.getElementById('price').value;

    // Simple validation
    if (!name || !price) {
        alert('Name und Preis erforderlich');
        return;
    }

    await fetch('?controller=products&action=store', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ name, price })
    });

    // Clear inputs
    document.getElementById('name').value = '';
    document.getElementById('price').value = '';

    loadProducts();
}

// Edit product
async function editProduct(id, name, price) {
    const newName = prompt('Neuer Name:', name);
    const newPrice = prompt('Neuer Preis:', price);

    if (!newName || !newPrice) return;

    await fetch('?controller=products&action=update', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id, name: newName, price: newPrice })
    });

    loadProducts();
}

// Delete product
async function deleteProduct(id) {
    if (!confirm('Produkt wirklich löschen?')) return;

    await fetch('?controller=products&action=delete', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id })
    });

    loadProducts();
}

// Load products on page load
loadProducts();
</script>

<?php require BASE_PATH . '/app/views/layout/footer.php'; ?>