// Load all products from the backend
function loadProducts() {
    fetch('?controller=products&action=api')
        .then(res => res.json())
        .then(data => {
            const tbody = document.getElementById('product-body');
            tbody.innerHTML = '';

            // Show message if no products exist
            if (!data.length) {
                tbody.innerHTML = '<tr><td colspan="4">Keine Produkte</td></tr>';
                return;
            }

            // Create table rows for each product
            data.forEach(p => {
                tbody.innerHTML += `
                    <tr>
                        <td>${p.id}</td>
                        <td>${p.name}</td>
                        <td>${p.price}</td>
                        <td>
                            <button onclick="editProduct(${p.id}, '${p.name}', ${p.price})">Bearbeiten</button>
                            <button onclick="deleteProduct(${p.id})">Löschen</button>
                        </td>
                    </tr>
                `;
            });
        });
}

// Edit an existing product
function editProduct(id, name, price) {
    // Ask user for new values
    const newName = prompt('Neuer Name:', name);
    const newPrice = prompt('Neuer Preis:', price);

    // Stop if input is empty
    if (!newName || !newPrice) return;

    // Send updated product to backend
    fetch('?controller=products&action=update', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            id: id,
            name: newName,
            price: newPrice
        })
    }).then(() => loadProducts());
}

// Delete a product by ID
function deleteProduct(id) {
    fetch('?controller=products&action=delete', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id })
    }).then(() => loadProducts());
}

// Load products when page is ready
document.addEventListener('DOMContentLoaded', loadProducts);