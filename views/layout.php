<?php 
    $url = 'https://api.github.com/users/Sekiro-html/repos';
    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_USERAGENT => 'Meu-Portfolio'
    ]);
    
    $resposta = curl_exec($curl);
    
    if($resposta != false){
        $repositorios = json_decode($resposta, true);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php require __DIR__ . '/includes/header.php'; ?>
    <main>
            <?php 
            foreach($paginatual as $pagina): ?>
            <section id="<?php echo $pagina['nome']?>">
                <h1 id="<?= $pagina['nome']; ?>titulo"><?= $pagina['nome']; ?></h1>
                <h2 id="<?= $pagina['nome'] ?>subtitulo"><?= $pagina['titulo']; ?></h2>
                <p id="<?= $pagina['nome'] ?>paragrafo"><?= $pagina['sobre']; ?></p>
                <?php 
                    switch($pagina['nome']){
                        case 'Projetos': 
                            foreach($repositorios as $repositorio){ ?>
                                <div class="Repositorios">
                                    <h3><?= $repositorio['name'] ?></h3>
                                    <span>Linguagen mais usada, <?= $repositorio['language'] ?></span>
                                    <a href='<?=$repositorio['html_url'] ?>'>veja mais</a>
                                </div>
                        <?php }
                        break;
                    }
                ?>
            </section>
        <?php endforeach?>
    </main>
</body>
</html>