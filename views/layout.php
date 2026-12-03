<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0f1020">
    <title>Portfólio | Gabriel Konrad</title>
    <link rel="stylesheet" href="./assets/CSS/style.css">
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
                            foreach($pagina['repositorios'] as $repositorio): ?>
                                <div>
                                    <h3><?= $repositorio['nomerepo'] ?></h3>
                                    <p>
                                        <?php if(!empty($repositorio['README']) && $repositorio['README'] != null){
                                            echo $repositorio['README'];
                                        }else{
                                            echo 'Repositorio sem README ou README vazio';
                                        }?>
                        <?php foreach($repositorio['linguagens'] as $linguagem => $porcentagem):
                        $cor = $coresLinguagens[strtolower($linguagem)] ?? '#999999';?>

                        <div class="item-legenda">
                            <span
                                class="cor-legenda"
                                style="background-color: <?= $cor ?>;">
                            </span>

                            <span>
                                <?= $linguagem ?>
                                <?= number_format($porcentagem, 1, ',', '.') ?>%
                            </span>
                        </div>

                    <?php endforeach; ?>
                                    </p>
                                    <a href="<?= $repositorio['link']; ?>">Veja mais</a>
                                </div>
                            <?php endforeach; 
                        break;

                        case 'Linguagens':
                            foreach($pagina['linguagens'] as $linguagem):?>
                                <div>
                                    <h3><?= $linguagem['nome'] ?></h3>
                                    <img src="<?= $linguagem['img'] ?>" alt="">
                                </div>
                <?php       endforeach;
                         break;
                    }
                ?>
            </section>
        <?php endforeach?>
    </main>
    <?php require __DIR__ . '/includes/footer.php' ?>
</body>
</html>