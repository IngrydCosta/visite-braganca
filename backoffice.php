<?php

require_once 'config/db.php';

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo = $_POST['tipo'] ?? '';
    $titulo = $_POST['titulo'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $imagem_url = $_POST['imagem_url'] ?? '';
    $legenda = $_POST['legenda'] ?? '';

    if (!empty($tipo) && !empty($titulo) && !empty($descricao)) {
        try {
            $sql = "INSERT INTO atracoes (tipo, titulo, descricao, imagem_url, legenda) VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$tipo, $titulo, $descricao, $imagem_url, $legenda]);
            $mensagem = "Atração inserida com sucesso!";
        } catch (PDOException $e) {
            $mensagem = "Erro ao inserir: " . $e->getMessage();
        }
    } else {
        $mensagem = "Por favor, preencha os campos obrigatórios.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Back-office - Visite Bragança</title>
    <link rel="stylesheet" href="index.css">
    <style>
        .backoffice-form {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .backoffice-form h2 {
            font-family: 'Playfair Display', serif;
            color: #1a1a1a;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-family: inherit;
        }
        .btn-submit {
            background-color: #d4af37;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }
        .btn-submit:hover {
            background-color: #b8962d;
        }
        .mensagem {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
            background: #e7f3fe;
            color: #31708f;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-menu">
            <h1>Back-office <span class="destaque">Bragança</span></h1>
            <nav>
                <ul>
                    <li> <a href="index.html">Site</a></li>
                    <li> <a href="atracoes/atracoes.php">Atrações</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="backoffice-form">
        <h2>Inserir Nova Atração</h2>
        
        <?php if ($mensagem): ?>
            <div class="mensagem"><?php echo htmlspecialchars($mensagem); ?></div>
        <?php endif; ?>

        <form action="backoffice.php" method="POST">
            <div class="form-group">
                <label for="tipo">Tipo (ex: MONUMENTO, NATUREZA):</label>
                <select name="tipo" id="tipo" required>
                    <option value="MONUMENTO">MONUMENTO</option>
                    <option value="PATRIMÔNIO">PATRIMÔNIO</option>
                    <option value="RELIGIOSO">RELIGIOSO</option>
                    <option value="NATUREZA">NATUREZA</option>
                </select>
            </div>
            <div class="form-group">
                <label for="titulo">Título:</label>
                <input type="text" name="titulo" id="titulo" required>
            </div>
            <div class="form-group">
                <label for="descricao">Descrição:</label>
                <textarea name="descricao" id="descricao" rows="5" required></textarea>
            </div>
            <div class="form-group">
                <label for="imagem_url">URL da Imagem (caminho relativo):</label>
                <input type="text" name="imagem_url" id="imagem_url" value="../img/img-atracoes/pexels-alves-mateus-260448-794558.jpg">
            </div>
            <div class="form-group">
                <label for="legenda">Legenda da Imagem:</label>
                <input type="text" name="legenda" id="legenda">
            </div>
            <button type="submit" class="btn-submit">Inserir Atração</button>
        </form>
    </main>

</body>
</html>
