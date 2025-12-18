<?php

class ProductController
{
    // show product page 
    public function index()
    {
        require BASE_PATH . '/app/views/products/index.php';
    }

     // return products as JSON (api simulation) 
    public function api()
    {
        header('Content-Type: application/json');
          // initialize demo products if not set
        if (!isset($_SESSION['products'])) {
            $_SESSION['products'] = [
                ['id' => 1, 'name' => 'Laptop', 'price' => 999],
                ['id' => 2, 'name' => 'Maus', 'price' => 29],
                ['id' => 3, 'name' => 'Tastatur', 'price' => 79],
            ];
        }
         // send products data
        echo json_encode([
            'data' => $_SESSION['products']
        ]);
        exit;
    }

    // create new product
    public function store()
    {
        header('Content-Type: application/json');
            // read JSON input
        $data = json_decode(file_get_contents('php://input'), true);
       // validate input 
        if (empty($data['name']) || empty($data['price'])) {
            http_response_code(400);
            echo json_encode(['message' => 'Name und Preis erforderlich']);
            exit;
        }
         // initialize products if needed
        $_SESSION['products'] ??= [];
        // generate new ID
        $id = count($_SESSION['products']) + 1;
       // save product in session
        $_SESSION['products'][] = [
            'id' => $id,
            'name' => $data['name'],
            'price' => $data['price']
        ];

        echo json_encode(['message' => 'Produkt erstellt']);
        exit;
    }

   // update existing product
    public function update()
    {
        header('Content-Type: application/json');
          
        $data = json_decode(file_get_contents('php://input'), true);

        if (
            empty($data['id']) ||
            empty($data['name']) ||
            empty($data['price'])
        ) {
            http_response_code(400);
            echo json_encode(['message' => 'Ungültige Daten']);
            exit;
        }
         // find product and update values
        foreach ($_SESSION['products'] as &$product) {
            if ($product['id'] == $data['id']) {
                $product['name']  = $data['name'];
                $product['price'] = $data['price'];
                break;
            }
        }

        echo json_encode(['message' => 'Produkt aktualisiert']);
        exit;
    }

        // delete product
    public function delete()
    {
        header('Content-Type: application/json');

        $data = json_decode(file_get_contents('php://input'), true);
        $id = $data['id'] ?? null;
           // checks if ID exists
        if (!$id) {
            http_response_code(400);
            echo json_encode(['message' => 'ID fehlt']);
            exit;
        }
            // remove product from session
        $_SESSION['products'] = array_values(
            array_filter($_SESSION['products'], fn($p) => $p['id'] != $id)
        );

        echo json_encode(['message' => 'Produkt gelöscht']);
        exit;
    }
}
