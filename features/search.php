
<?php
/** @var string $query */
?>

<div class="search-container mb-4">

    <form action="index.php" method="GET">

        <div class="input-group input-group-lg">

            <!-- Input keyword film -->
            <input
                type="search"
                name="q"
                class="form-control"
                placeholder="Search your favorite movies..."
                value="<?= htmlspecialchars(
                    $query,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
                required
            >

            <!-- Tombol Search -->
            <button
                class="btn btn-primary px-4"
                type="submit"
            >
                <i class="bi bi-search"></i>
                Search
            </button>

        </div>

    </form>

</div>
