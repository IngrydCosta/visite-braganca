<?php

header("Content-Type: application/json; charset=UTF-8");
require_once '../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        try {
            $stmt = $pdo->query("SELECT * FROM atracoes");
            $resultado = $stmt->fetchAll();
            echo json_encode($resultado);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["erro" => "Erro ao consultar base de dados"]);
        }
        break;

    case 'PUT':
        
        $json = file_get_contents('php://input');
        $dados = json_decode($json, true);

        if (isset($dados['id']) && (isset($dados['titulo']) || isset($dados['descricao']))) {
            try {
                
                $updates = [];
                $params = [];
                if (isset($dados['titulo'])) {
                    $updates[] = "titulo = ?";
                    $params[] = $dados['titulo'];
                }
                if (isset($dados['descricao'])) {
                    $updates[] = "descricao = ?";
                    $params[] = $dados['descricao'];
                }
                $params[] = $dados['id'];

                $sql = "UPDATE atracoes SET " . implode(", ", $updates) . " WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);

                if ($stmt->rowCount() > 0) {
                    echo json_encode(["mensagem" => "Atração atualizada com sucesso"]);
                } else {
                    echo json_encode(["mensagem" => "Nenhuma alteração realizada ou ID não encontrado"]);
                }
            } catch (PDOException $e) {
                http_response_code(500);
                echo json_encode(["erro" => "Erro ao atualizar: " . $e->getMessage()]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["erro" => "Dados insuficientes (id e título/descrição necessários)"]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["erro" => "Método não permitido. Use GET ou PUT."]);
        break;
}
?>
