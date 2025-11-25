<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/styles/ex-01/styles.css">
    <title>Ex-01</title>
</head>

<body>

    <h1>Stocks</h1>

    <ul>
        <?php foreach ($stocks as $stock) {
            require path_to('views/partials/stock.partial.php');
        }
        ?>
    </ul>

</body>

</html>