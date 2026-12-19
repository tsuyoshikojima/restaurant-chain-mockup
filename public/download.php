<?php

declare(strict_types=1);

use App\Models\RestaurantChain;

require_once __DIR__ . '/../vendor/autoload.php';

// HTTPメソッドががPOSTであることを検証
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Method Not Allowed');
}

// パラメータの取得と検証
$chainEmployeeCount = filter_input(
    INPUT_POST,
    "chainEmployeeCount",
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 1,
            'max_range' => 100
        ]
    ]
);

$minSalary = filter_input(
    INPUT_POST,
    "minSalary",
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 200000
        ]
    ]
);

$maxSalary = filter_input(
    INPUT_POST,
    "maxSalary",
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'max_range' => 400000
        ]
    ]
);

$locationCount = filter_input(
    INPUT_POST,
    "locationCount",
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 1,
            'locationCount' => 20
        ]
    ]
);

$minZipCode = filter_input(
    INPUT_POST,
    "minZipCode",
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 0,
            'max_range' => 99999
        ]
    ]
);

$maxZipCode = filter_input(
    INPUT_POST,
    "maxZipCode",
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 0,
            'max_range' => 99999
        ]
    ]
);

$parameters = [$chainEmployeeCount, $minSalary, $maxSalary, $minZipCode, $maxZipCode];

if (in_array(null, $parameters)) {
    http_response_code(400);
    exit('Missing parameters.');
}

if (in_array(false, $parameters)) {
    http_response_code(400);
    exit('Invalid parameters.');
}

if ($minSalary > $maxSalary) {
    http_response_code(400);
    exit('Minimum salary cannot exceed maximum salary.');
}

if ($minZipCode > $maxZipCode) {
    http_response_code(400);
    exit('Minimum zip code cannot exceed maximum zip code.');
}

// ファイル形式の検証
$format = $_POST['format'] ?? null;
$allowedFormats = ['html', 'markdown', 'json', 'txt'];

if (!in_array($format, $allowedFormats)) {
    http_response_code(400);
    exit('');
}

$restaurantChain = RestaurantChain::randomGenerator(
    $chainEmployeeCount,
    $minSalary,
    $maxSalary,
    $minZipCode,
    $maxZipCode,
    $locationCount
);

switch ($format) {
    case 'html':
        $content = $restaurantChain->toHTML();
        $contentType = 'text/html';
        $filename = 'restaurant-chain.html';
        break;
    case 'json':
        $content = json_encode($restaurantChain->toArray(), JSON_PRETTY_PRINT);
        $contentType = 'application/json';
        $filename = 'restaurant-chain.json';
        break;
    case 'markdown':
        $content = $restaurantChain->toMarkdown();
        $contentType = 'text/markdown';
        $filename = 'restaurant-chain.md';
        break;
    case 'txt':
        $content = $restaurantChain->toString();
        $contentType = 'text/plain';
        $filename = 'restaurant-chain.txt';
        break;
}

header("Content-Type:{$contentType}");
header("Content-Disposition: attachment; filename={$filename}");
echo $content;