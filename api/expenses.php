<?php
    declare(strict_types=1);

    require_once __DIR__ . '/../db.php';
    header('Content-Type: application/json; charset=utf-8');

    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'GET') {
        $stmt = $pdo->query('SELECT id, title, amount, category, created_at FROM expenses ORDER BY id DESC');
        echo json_encode($stmt->fetchAll());
        exit;
        # code...
    }
    if ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true)??[];
        $title=trim((string)($data['title']??''));
        $amount=(float)($data['amount']??0);
        $category=trim((string)($data['category']??'food'));
        

        $category= strtolower(trim((string)($data['category'] ?? '')));
        if($category=== 'vetements' || $category === 'clothes'){
            $category = 'clothes';
        }
        $allowedCategories = ['food','skincare', 'transport', 'entertainment', 'utilities', 'clothes','other'];
        if($title===''|| $amount<=0|| !in_array($category, $allowedCategories,true)){
                http_response_code(422);
                echo json_encode(['error'=>'Données Invalides']);
                exit;
        }
        $stmt= $pdo->prepare('INSERT INTO expenses (title, amount, category) VALUES (:title, :amount, :category)');
        $stmt->execute([
            'title'=>$title,
            'amount'=>$amount,
            'category'=>$category
        ]);
        http_response_code(201);
        echo json_encode(['id'=> (int)$pdo->lastInsertId()]);
        exit;
    }
        if ($method === 'DELETE'){
            $id =(int)($_GET['id']?? 0);
            if($id<=0){
                http_response_code(400);
                echo json_encode(['error'=>'ID Invalide']);
                exit;
            }
            $stmt = $pdo->prepare('DELETE FROM expenses WHERE id= :id');
            $stmt->execute(['id' => $id]);
            echo json_encode(['deleted'=> true]);
            exit;
        }
        http_response_code(405);
        echo json_encode(['error' => 'Methode non autorisee']);

    
?>