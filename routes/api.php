<?php

if (strpos($uri, '/api/') === 0) {
    
    $input = json_decode(file_get_contents('php://input'), true) ?? [];
    $db = DB::connection();
    
    if ($uri === '/api/login' && $method === 'POST') {
        $email = $input['email'] ?? '';
        $password = $input['password'] ?? '';
        
        if (!empty($email) && !empty($password)) {
            $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user'] = $user;
                unset($user['password']);
                jsonResponse(['success' => true, 'user' => $user, 'token' => session_id()]);
            }
        }
        jsonResponse(['success' => false, 'message' => 'Credenciais inválidas'], 401);
    }
    
    if ($uri === '/api/logout' && $method === 'POST') {
        session_destroy();
        jsonResponse(['success' => true, 'message' => 'Logout realizado']);
    }
    
    // Pareceres CRUD API
    if (preg_match('#^/api/pareceres$#', $uri)) {
        // LIST
        if ($method === 'GET') {
            $status = $_GET['status'] ?? null;
            $sql = "SELECT p.*, u.nome as user_name, a.nome as area_nome 
                    FROM pareceres p 
                    LEFT JOIN users u ON p.user_id = u.id 
                    LEFT JOIN areas a ON p.area_id = a.id";
            
            if ($status) {
                $sql .= " WHERE p.status = " . $db->quote($status);
            }
            
            $sql .= " ORDER BY p.created_at DESC";
            $pareceres = $db->query($sql)->fetchAll();
            jsonResponse(['success' => true, 'data' => $pareceres]);
        }
        
        // CREATE
        if ($method === 'POST') {
            $stmt = $db->prepare("
                INSERT INTO pareceres (user_id, area_id, titulo, descricao, status, latitude, longitude, observacoes) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $_SESSION['user_id'] ?? 1,
                $input['area_id'] ?? null,
                $input['titulo'],
                $input['descricao'] ?? null,
                $input['status'] ?? 'pendente',
                $input['latitude'] ?? null,
                $input['longitude'] ?? null,
                $input['observacoes'] ?? null
            ]);
            
            $id = $db->lastInsertId();
            $parecer = $db->query("SELECT * FROM pareceres WHERE id = $id")->fetch();
            jsonResponse(['success' => true, 'data' => $parecer, 'message' => 'Parecer criado com sucesso'], 201);
        }
    }
    
    if (preg_match('#^/api/pareceres/(\d+)$#', $uri, $matches)) {
        $id = $matches[1];
        
        // SHOW
        if ($method === 'GET') {
            $stmt = $db->prepare("
                SELECT p.*, u.nome as user_name, a.nome as area_nome 
                FROM pareceres p 
                LEFT JOIN users u ON p.user_id = u.id 
                LEFT JOIN areas a ON p.area_id = a.id 
                WHERE p.id = ?
            ");
            $stmt->execute([$id]);
            $parecer = $stmt->fetch();
            
            if ($parecer) {
                jsonResponse(['success' => true, 'data' => $parecer]);
            }
            jsonResponse(['success' => false, 'message' => 'Parecer não encontrado'], 404);
        }
        
        // UPDATE
        if ($method === 'PUT') {
            $stmt = $db->prepare("
                UPDATE pareceres 
                SET titulo = ?, descricao = ?, status = ?, area_id = ?, 
                    latitude = ?, longitude = ?, observacoes = ? 
                WHERE id = ?
            ");
            $stmt->execute([
                $input['titulo'],
                $input['descricao'] ?? null,
                $input['status'],
                $input['area_id'] ?? null,
                $input['latitude'] ?? null,
                $input['longitude'] ?? null,
                $input['observacoes'] ?? null,
                $id
            ]);
            
            $parecer = $db->query("SELECT * FROM pareceres WHERE id = $id")->fetch();
            jsonResponse(['success' => true, 'data' => $parecer, 'message' => 'Parecer atualizado com sucesso']);
        }
        
        // DELETE
        if ($method === 'DELETE') {
            $db->exec("DELETE FROM pareceres WHERE id = $id");
            jsonResponse(['success' => true, 'message' => 'Parecer deletado com sucesso']);
        }
    }
    
    // Areas CRUD API
    if (preg_match('#^/api/areas$#', $uri)) {
        // LIST
        if ($method === 'GET') {
            $areas = $db->query("SELECT * FROM areas ORDER BY nome")->fetchAll();
            jsonResponse(['success' => true, 'data' => $areas]);
        }
        
        // CREATE
        if ($method === 'POST') {
            $stmt = $db->prepare("
                INSERT INTO areas (nome, tipo, geojson, cor_exibicao, descricao) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $input['nome'],
                $input['tipo'] ?? 'restricao',
                $input['geojson'],
                $input['cor_exibicao'] ?? '#FF0000',
                $input['descricao'] ?? null
            ]);
            
            $id = $db->lastInsertId();
            $area = $db->query("SELECT * FROM areas WHERE id = $id")->fetch();
            jsonResponse(['success' => true, 'data' => $area, 'message' => 'Área criada com sucesso'], 201);
        }
    }
    
    if (preg_match('#^/api/areas/(\d+)$#', $uri, $matches)) {
        $id = $matches[1];
        
        // SHOW
        if ($method === 'GET') {
            $area = $db->query("SELECT * FROM areas WHERE id = $id")->fetch();
            if ($area) {
                jsonResponse(['success' => true, 'data' => $area]);
            }
            jsonResponse(['success' => false, 'message' => 'Área não encontrada'], 404);
        }
        
        // UPDATE
        if ($method === 'PUT') {
            $stmt = $db->prepare("
                UPDATE areas 
                SET nome = ?, tipo = ?, geojson = ?, cor_exibicao = ?, descricao = ? 
                WHERE id = ?
            ");
            $stmt->execute([
                $input['nome'],
                $input['tipo'],
                $input['geojson'],
                $input['cor_exibicao'],
                $input['descricao'] ?? null,
                $id
            ]);
            
            $area = $db->query("SELECT * FROM areas WHERE id = $id")->fetch();
            jsonResponse(['success' => true, 'data' => $area, 'message' => 'Área atualizada com sucesso']);
        }
        
        // DELETE
        if ($method === 'DELETE') {
            $db->exec("DELETE FROM areas WHERE id = $id");
            jsonResponse(['success' => true, 'message' => 'Área deletada com sucesso']);
        }
    }
    
    // 404
    jsonResponse(['success' => false, 'message' => 'Endpoint não encontrado'], 404);
}
