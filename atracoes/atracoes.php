<?php

require_once '../config/db.php';


try {
    $stmt = $pdo->query("SELECT * FROM atracoes");
    $atracoes = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Erro ao carregar atrações: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atrações</title>
    <link rel="stylesheet" href="atracoes.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300..700;1,300..700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
</head>
<body>
    
    <header>
        <div class="header-menu">
            <h1>Visite <span class="destaque">Bragança</span></h1>
            <nav>
                <ul>
                    <li> <a href="../index.html">Home</a></li>
                    <li> <a href="atracoes.php" class="ativo">Atrações</a></li>
                    <li> <a href="../guia/guia.html">Guia</a></li>
                    <li> <a href="../roteiros/roteiros.html">Roteiros</a></li>
                    <li> <a href="../about/about.html">Sobre</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="conteudo">
        <div class="conteudo-principal">
            <h3><span id="atracoes">ATRAÇÕES</span></h3>
            <h1 class="frase">Os <span class="destaque-principal">lugares</span>,</h1>
            <h1>que contam</h1>
            <h1>Bragança.</h1>
            <h2>Da cidadela medieval às serras intocadas, uma seleção dos pontos</h2> 
            <h2>imperdíveis para qualquer viajante.</h2>
        </div>
    </section>

    <?php 
   
    $index = 0;
    foreach ($atracoes as $atracao): 
        $tipo = strtolower($atracao['tipo']);
        $secao_class = "";
        $container_class = "";
        $img_class = "";

        switch($atracao['tipo']) {
            case 'MONUMENTO':
                $secao_class = "monumento-info";
                $container_class = "monumento-container";
                $img_class = "img-castelo";
                break;
            case 'PATRIMÔNIO':
                $secao_class = "patrimonio-info";
                $container_class = "patrimonio-container";
                $img_class = "img-domusmunicipalis";
                break;
            case 'RELIGIOSO':
                $secao_class = "religioso-info";
                $container_class = "religioso-container";
                $img_class = "img-secatedral";
                break;
            case 'NATUREZA':
                $secao_class = "natureza-info";
                $container_class = "natureza-container";
                $img_class = "img-parque";
                break;
            default:
                $secao_class = "monumento-info";
                $container_class = "monumento-container";
                $img_class = "img-atracao-generica";
        }
    ?>
    <section class="<?php echo $secao_class; ?>">
        <div class="<?php echo $container_class; ?>">
            <?php if ($index % 2 == 0): ?>
                <div class="<?php echo $img_class; ?> foto-clicavel" 
                     style="background-image: url('<?php echo htmlspecialchars($atracao['imagem_url']); ?>'); background-size: cover; background-position: center;"
                     data-src="<?php echo htmlspecialchars($atracao['imagem_url']); ?>" 
                     data-legenda="<?php echo htmlspecialchars($atracao['legenda']); ?>"></div>
                <div class="coluna-texto">
                    <span class="subtitulo"><?php echo htmlspecialchars($atracao['tipo']); ?></span>
                    <h1><?php echo htmlspecialchars($atracao['titulo']); ?></h1>
                    <p><?php echo htmlspecialchars($atracao['descricao']); ?></p>
                </div>
            <?php else:  ?>
                <div class="coluna-texto">
                    <span class="subtitulo"><?php echo htmlspecialchars($atracao['tipo']); ?></span>
                    <h1><?php echo htmlspecialchars($atracao['titulo']); ?></h1>
                    <p><?php echo htmlspecialchars($atracao['descricao']); ?></p>
                </div>
                <div class="<?php echo $img_class; ?> foto-clicavel" 
                     style="background-image: url('<?php echo htmlspecialchars($atracao['imagem_url']); ?>'); background-size: cover; background-position: center;"
                     data-src="<?php echo htmlspecialchars($atracao['imagem_url']); ?>" 
                     data-legenda="<?php echo htmlspecialchars($atracao['legenda']); ?>"></div>
            <?php endif; ?>
        </div>
    </section>
    <?php 
        $index++;
    endforeach; 
    ?>

    <footer class="rodape-info">
        <div class="rodape-container">
            <div class="coluna-visite">
                <h3>Visite <span class="detalhes">Bragança</span></h3>
                <h4>Um convite para descobrir a cidade-castelo </h4> 
                <h4>a hospitalidade de quem vive a serra.</h4>
            </div>

            <div class="coluna-explorar">
                <h3>Explorar</h3>
                <a href="atracoes.php" class="link-rodape">Atrações</a>
                <a href="../roteiros/roteiros.html" class="link-rodape">Roteiros</a>
                <a href="../guia/guia.html" class="link-rodape">Guia prático</a>
                <a href="../about/about.html" class="link-rodape">Sobre</a>
            </div>
           
            <div class="coluna-contacto">
                <h3>Contacto</h3>
                <h4>Bragança, Portugal</h4>
                <h4>braganca@visitebraganca.pt</h4>
            </div>
        </div>
    </footer>

    <script src="../index.js"></script>

    <div id="modal" class="modal-overlay" onclick="fecharModal()">
        <span class="fechar-btn">&times;</span>
        <img id="img-ampliada" class="modal-conteudo">
        <div id="legenda-modal"></div>
    </div>

</body>
</html>
