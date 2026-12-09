
<?php

// defult 
// $config = require __DIR__ . '/config.php';

// $apiKey = $config['api_key'];
// $baseUrl = $config['base_url'];

// $movies = [];
// $error = null;

// // Default collection untuk tampilan awal
// $defaultQuery = 'batman';

// if (empty($apiKey)) {
//     $error = 'API Key OMDb belum dikonfigurasi.';
// } else {
//     $url = $baseUrl . '?' . http_build_query([
//         'apikey' => $apiKey,
//         's' => $defaultQuery,
//     ]);

//     $ch = curl_init();

//     curl_setopt_array($ch, [
//         CURLOPT_URL => $url,
//         CURLOPT_RETURNTRANSFER => true,
//         CURLOPT_TIMEOUT => 15,
//         CURLOPT_CONNECTTIMEOUT => 5,
//     ]);

//     $response = curl_exec($ch);
//     $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
//     $curlError = curl_error($ch);

//     curl_close($ch);

//     if ($response === false) {
//         $error = 'Gagal menghubungi server OMDb.';
//     } elseif ($httpCode !== 200) {
//         $error = 'Server OMDb memberikan HTTP status ' . $httpCode;
//     } else {
//         $data = json_decode($response, true);

//         if (json_last_error() !== JSON_ERROR_NONE) {
//             $error = 'Response OMDb bukan JSON yang valid.';
//         } elseif (($data['Response'] ?? 'False') === 'True') {
//             $movies = $data['Search'] ?? [];
//         } else {
//             $error = $data['Error'] ?? 'Data film tidak ditemukan.';
//         }
//     }
// }

//integration ver
$config = require __DIR__ . '/config.php';

require_once __DIR__ . '/includes/api.php';

$apiKey = $config['api_key'];

$query = trim($_GET['q'] ?? 'batman');

$type = $_GET['type'] ?? '';

$page = max(1, min(100, (int) ($_GET['page'] ?? 1)));

if (!in_array($type, ['', 'movie', 'series', 'episode'], true)) {
    $type = '';
}

$data = fetchMovies(
    $apiKey,
    $query,
    $type,
    $page
);

$movies = $data['Search'] ?? [];

$totalResults = (int) ($data['totalResults'] ?? 0);

$error = ($data['Response'] ?? 'False') === 'False'
    ? ($data['Error'] ?? 'Data tidak ditemukan')
    : null;

// Menyiapkan data untuk ditampilkan
$movies = $data['Search'] ?? [];

$error = null;

if (empty($apiKey)) {
    $error = 'API Key OMDb belum dikonfigurasi.';
} elseif (($data['Response'] ?? 'False') !== 'True') {
    $error = $data['Error'] ?? 'Data film tidak ditemukan.';
}

?>


<!DOCTYPE html>
<html lang="id">

<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Movie Explorer | OMDb</title>

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --bg: #0b1020;
            --surface: #151c2e;
            --muted: #94a3b8;
            --accent: #8b5cf6;
        }

        body {
            background: var(--bg);
            color: #f8fafc;
            font-family: 'Inter', sans-serif;
        }

        .navbar {
            background: rgba(11, 16, 32, 0.95);
            border-bottom: 1px solid #252d40;
        }

        .brand {
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand span {
            color: var(--accent);
        }

        .hero {
            padding: 75px 0 55px;
            background:
                radial-gradient(ellipse at top right,
                    rgba(139, 92, 246, 0.2),
                    transparent 55%);
        }

        .hero-label {
            color: #a78bfa;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 3px;
        }

        .hero h1 {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 800;
            letter-spacing: -2px;
        }

        .hero p {
            color: var(--muted);
        }

        .section-title {
            font-weight: 700;
        }

        .movie-card {
            background: var(--surface);
            border: 1px solid #252d40;
            border-radius: 14px;
            overflow: hidden;
            height: 100%;
            transition: transform .25s, border-color .25s;
        }

        .movie-card:hover {
            transform: translateY(-6px);
            border-color: var(--accent);
        }

        .poster-wrapper {
            background: #20283a;
            aspect-ratio: 2 / 3;
            overflow: hidden;
        }

        .poster {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .poster-placeholder {
            display: flex;
            height: 100%;
            align-items: center;
            justify-content: center;
            color: var(--muted);
        }

        .movie-info {
            padding: 16px;
        }

        .movie-title {
            font-weight: 700;
            font-size: 15px;
            line-height: 1.5;
        }

        .movie-year {
            color: var(--muted);
            font-size: 13px;
        }

        .movie-type {
            background: rgba(139, 92, 246, .15);
            color: #c4b5fd;
            font-size: 11px;
            text-transform: uppercase;
        }

        .footer {
            border-top: 1px solid #252d40;
            color: var(--muted);
        }

        .empty-state {
            background: var(--surface);
            border: 1px solid #252d40;
            border-radius: 14px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg py-3">
        <div class="container">
            <a class="navbar-brand brand text-white" href="index.php">
                MOVIE<span>EXPLORER</span>
            </a>

            <span class="text-secondary small">
                Powered by OMDb
            </span>
        </div>
    </nav>

    <header class="hero">
        <div class="container">
            <div class="hero-label mb-3">
                YOUR CINEMA DATABASE
            </div>

            <h1>
                Discover the world<br>
                of <span style="color:#a78bfa">movies.</span>
            </h1>

            <p class="mt-3 mb-0">
                Explore movie information collected from the
                Open Movie Database.
            </p>
        </div>
    </header>

    <main class="container pb-5">
    <?php include __DIR__ . '/features/search.php'; ?>

        <div class="row align-items-end mb-4">

            <div class="col-lg-8">

                <?php include __DIR__ . '/features/search.php'; ?>

            </div>

            <div class="col-lg-4">

                <?php include __DIR__ . '/features/filter.php'; ?>

            </div>

        </div>

        <h2 class="mb-4">
            Movie Results
        </h2>

        <?php if ($error): ?>

            <div class="alert alert-warning">
                <?= htmlspecialchars($error) ?>
            </div>

        <?php else: ?>

            <p class="text-secondary">
                Found <?= $totalResults ?> results
            </p>

            <div class="row g-4">

                <?php foreach ($movies as $movie): ?>

                    <div class="col-6 col-md-4 col-lg-3">

                        <div class="movie-card">

                            <div class="poster-wrapper">

                                <?php if (($movie['Poster'] ?? 'N/A') !== 'N/A'): ?>

                                    <img
                                        src="<?= htmlspecialchars($movie['Poster']) ?>"
                                        class="poster"
                                        alt="Movie Poster">

                                <?php else: ?>

                                    <div class="poster-placeholder">
                                        No Poster
                                    </div>

                                <?php endif; ?>

                            </div>

                            <div class="movie-info">

                                <h5 class="movie-title">
                                    <?= htmlspecialchars($movie['Title']) ?>
                                </h5>

                                <div class="d-flex justify-content-between">

                                    <span class="movie-year">
                                        <?= htmlspecialchars($movie['Year']) ?>
                                    </span>

                                    <span class="badge movie-type">
                                        <?= htmlspecialchars($movie['Type']) ?>
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <?php include __DIR__ . '/features/pagination.php'; ?>

        <?php endif; ?>

    </main>

    <footer class="footer py-4 mt-5">
        <div class="container text-center small">
            Movie Explorer &copy; <?= date('Y') ?>
            · Data provided by OMDb API
        </div>
    </footer>

</body>

</html>