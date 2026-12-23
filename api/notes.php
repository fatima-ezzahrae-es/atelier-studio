<?php
    declare(strict_types=1);

    require_once __DIR__ . '/../db.php';
    header('Content-Type: application/json; charset=utf-8');

    $method= $_SERVER['REQUEST_METHOD'];

    if($method == 'GET'){
        $stmt = $pdo->query('SELECT id, title, body, color, created_at FROM notes ORDER BY id DESC');
        echo json_encode($stmt->fetchAll());
        exit;
    }

    if($method ==='POST'){
        $data =json_decode(file_get_contents('php://input'),true)??[];
        $title = trim((string)($data['title']??''));
        $body = trim((string)($data['body']??''));
        $color = trim((string)($data['color']??'#ffffff'));

        $allowedColors =['#ffffff','#f3efe6','#efedfc','#eef7e3'];
        if($title ===''|| $body === ''){
            http_response_code(422);
            echo json_encode(['error'=>'Titre et contenu requis']);
            exit;

        }
        if(!in_array($color,$allowedColors, true)){
            $color= '#ffffff';
        }
        $stmt= $pdo->prepare('INSERT INTO notes (title, body, color) VALUES (:title, :body, :color)');
        $stmt->execute([
            'title' => $title,
            'body'  => $body,
            'color' => $color,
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
            $stmt = $pdo->prepare('DELETE FROM notes WHERE id= :id');
            $stmt->execute(['id' => $id]);
            echo json_encode(['deleted'=> true]);
            exit;
        }
http_response_code(405);
echo json_encode(['error'=> 'Methode non autorisee']);
?>