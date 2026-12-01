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
            <?php foreach($paginatual as $pagina): ?>
            <section id="<?php echo $pagina['nome']; ?>">

            </section>
        <?php endforeach?>
    </main>
</body>
</html>