<?php
function generatePortfolio($dir, $itemsPerRow = 4, $dataFile = "data/datas.json") {
    $dir = rtrim($dir, "/");
    $files = glob($dir . "/portfolio*.jpg");
    if ($files === false || count($files) === 0) {
        return;
    }

    sort($files, SORT_NATURAL | SORT_FLAG_CASE);

    $text = [];
    if (is_readable($dataFile)) {
        $json = file_get_contents($dataFile);
        $data = json_decode($json, true);
        if (is_array($data) && isset($data["text_portfolio"]) && is_array($data["text_portfolio"])) {
            $text = $data["text_portfolio"];
        }
    }

    $count = count($files);
    for ($i = 0; $i < $count; $i++) {
        if ($i % $itemsPerRow === 0) {
            echo '<div class="row">';
        }

        $file = $files[$i];
        $filename = basename($file);
        $label = $text[$filename] ?? ("Web stránka " . ($i + 1));
        $safeLabel = htmlspecialchars($label, ENT_QUOTES, "UTF-8");
        $safeFile = htmlspecialchars($file, ENT_QUOTES, "UTF-8");

        echo '<div class="col-25 portfolio text-white text-center" style="background-image: url(\'' . $safeFile . '\');">';
        echo $safeLabel;
        echo '</div>';

        if ($i % $itemsPerRow === $itemsPerRow - 1 || $i === $count - 1) {
            echo '</div>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Moja stránka</title>
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/portfolio.css">
        <link rel="stylesheet" href="css/banner.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    </head>
    <body>
        <?php require_once "parts/header.php"; ?>

        <main>
            <section class="banner">
                <div class="container text-white">
                    <h1>Portfólio</h1>
                </div>
            </section>
              <section class="container">
                <?php generatePortfolio("img"); ?>
            </section>   

        </main>
        <?php require_once "parts/footer.php"; ?>
    <script src="js/menu.js"></script>
    </body>
</html>
