<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Models\RestaurantChain;

$count = filter_input(
    INPUT_GET,
    'count',
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 1,
            'max_range' => 3
        ]
    ]
);

if ($count === false) {
    http_response_code(400);
    exit('Invalid count parameter');
}

$count = $count ?? 1;

$restaurantChains = [];

for ($i = 0; $i < $count; $i++) {
    $restaurantChains[] = RestaurantChain::randomGenerator();
}

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Restaurant Chain Mockup</title>
        <link rel="stylesheet" href="/css/style.css">
    </head>

    <body>
        <header>
            <h1>Restaurant Chain Mockup</h1>
            <p>Randomly generated restaurant chain information</p>
        </header>

        <main>
            <form method="GET" action="/">
                <label for="count">Number of Chains:</label>

                <input
                    type="number"
                    id="count"
                    name="count"
                    min="1"
                    max="3"
                    value="<?= $count ?>"
                    required
                >

                <button type="submit">Generate</button>
            </form>

            <div class="restaurant-chains">
                <?php foreach ($restaurantChains as $chain): ?>
                    <?= $chain->toHTML() ?>
                <?php endforeach; ?>
            </div>
        </main>
    </body>
</html>