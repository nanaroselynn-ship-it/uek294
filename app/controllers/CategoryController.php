<?php

class CategoryController
{
   // show categories page 
    public function index()
    {
        require BASE_PATH . '/app/views/categories/index.php';
    }

   // return categories as JSON (API simulation)
    public function api()
    {
        header('Content-Type: application/json');
            
        $_SESSION['categories'] ??= [];
         // sends categories data
        echo json_encode([
            'data' => array_values($_SESSION['categories'])
        ]);
        exit;
    }

    // create new category
    public function store()
    {
        header('Content-Type: application/json');
           // reads JSON input
        $data = json_decode(file_get_contents('php://input'), true);
           // check if name is provided
        if (empty($data['name'])) {
            http_response_code(400);
            echo json_encode(['message' => 'Name erforderlich']);
            exit;
        }
           //initialize the categories if needed
        $_SESSION['categories'] ??= [];
         // generate new ID
        $id = count($_SESSION['categories']) + 1;
         // saves category in session
        $_SESSION['categories'][$id] = [
            'id' => $id,
            'name' => $data['name']
        ];

        echo json_encode(['message' => 'Kategorie erstellt']);
        exit;
    }

    // update existing category
    public function update()
    {
        header('Content-Type: application/json');
           // read JSON input 
        $data = json_decode(file_get_contents('php://input'), true);
            // check required data
        if (empty($data['id']) || empty($data['name'])) {
            http_response_code(400);
            echo json_encode(['message' => 'ID und Name erforderlich']);
            exit;
        }
           // check if categories exists
        if (!isset($_SESSION['categories'][$data['id']])) {
            http_response_code(404);
            echo json_encode(['message' => 'Kategorie nicht gefunden']);
            exit;
        }
           // update category name
        $_SESSION['categories'][$data['id']]['name'] = $data['name'];

        echo json_encode(['message' => 'Kategorie aktualisiert']);
        exit;
    }

    // delete category
    public function delete()
    {
        header('Content-Type: application/json');
         // read JSON input
        $data = json_decode(file_get_contents('php://input'), true);
          // check if ID is provided
        if (empty($data['id'])) {
            http_response_code(400);
            echo json_encode(['message' => 'ID erforderlich']);
            exit;
        }
        // remove category from session
        unset($_SESSION['categories'][$data['id']]);

        echo json_encode(['message' => 'Kategorie gelöscht']);
        exit;
    }
}
