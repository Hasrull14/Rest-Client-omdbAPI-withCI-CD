
<?php

$localConfig = [];

$localConfigPath = __DIR__ . '/config.local.php';

if (file_exists($localConfigPath)) {
    $localConfig = require $localConfigPath;
}

return [
    'api_key' => getenv('OMDB_API_KEY')
        ?: ($localConfig['api_key'] ?? ''),

    'base_url' => 'https://www.omdbapi.com/',
];
