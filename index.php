<?php
require_once __DIR__ . "/function.php";
require_once __DIR__ . "/server.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="style.css" rel="stylesheet">
    <title>PHP dischi json</title>
</head>

<body>
    <header>
        <img src="./img/spotify-logo.png" alt="logo-spotify">
    </header>
    <main class="p-5">
        <div class="container p-4">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card shadow border-0 bg-light">
                        <div class="card-body p-4">
                            <h2 class="text-center mb-4">🎵 Aggiungi un nuovo Disco</h2>

                            <form action="index.php" method="POST" class="row g-3">
                                <div class="col-md-6">
                                    <label for="title" class="form-label fw-bold">Titolo Album</label>
                                    <input type="text" class="form-control" id="title" name="title" placeholder="Es: Blue Lines" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="author" class="form-label fw-bold">Autore</label>
                                    <input type="text" class="form-control" id="author" name="author" placeholder="Es: Massive Attack" required>
                                </div>

                                <div class="col-md-4">
                                    <label for="year" class="form-label fw-bold">Anno</label>
                                    <input type="number" class="form-control" id="year" name="year" placeholder="1991" required>
                                </div>

                                <div class="col-md-8">
                                    <label for="genre" class="form-label fw-bold">Genere</label>
                                    <input type="text" class="form-control" id="genre" name="genre" placeholder="Es: Trip Hop" required>
                                </div>

                                <div class="col-12">
                                    <label for="poster" class="form-label fw-bold">URL Immagine Copertina</label>
                                    <input type="url" class="form-control" id="poster" name="poster" placeholder="https://link-immagine.jpg">
                                </div>

                                <div class="col-12 text-center mt-4">
                                    <button type="submit" class="btn btn-dark btn-lg px-5 shadow-sm">
                                        Aggiungi alla Collezione
                                    </button>
                                    <?php if ($error !== "") { ?>
                                        <div class="alert alert-danger mt-3" role="alert">
                                            <?php echo $error; ?>
                                        </div>
                                    <?php }; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-5">
                <?php foreach ($dischi_array as $disco) {
                    $cheked_img = $disco["poster"];
                    if ($cheked_img === "") {
                        $cheked_img = "./img/default.png";
                    }

                ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            <img src="<?php echo $cheked_img; ?>" class="card-img-top" alt="<?php echo $disco['title']; ?>">

                            <div class="card-body text-center d-flex flex-column">
                                <h5 class="card-title fw-bold"><?php echo $disco['title']; ?></h5>

                                <p class="card-text mb-1 text-secondary"><?php echo $disco['author']; ?></p>

                                <div class="mt-auto pt-2 border-top">
                                    <span class="badge rounded-pill bg-dark"><?php echo $disco['year']; ?></span>
                                    <small class="d-block text-muted mt-2 fst-italic"><?php echo $disco['genre']; ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>

            </div>
    </main>
</body>

</html>