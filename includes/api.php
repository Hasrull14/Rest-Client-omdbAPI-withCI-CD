
<?php

function fetchMovies(
    string $apiKey,
    string $query = 'batman',
    string $type = '',
    int $page = 1
): array {
    $params = [
        'apikey' => $apiKey,
        's' => $query,
        'page' => $page,
    ];

    if ($type !== '') {
        $params['type'] = $type;
    }

    $url = 'https://www.omdbapi.com/?'
        . http_build_query($params);

    $ch = curl_init($url);

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    if ($response === false || $httpCode !== 200) {
        return [
            'Response' => 'False',
            'Error' => 'Failed to fetch API',
        ];
    }

    return json_decode($response, true) ?? [];
}
