<?php require_once(__DIR__ . '/includes/header.php'); ?>
<?php require_once(__DIR__ . '/includes/login.php'); ?>
<?php if (isset($_SESSION['loggedUser'])) : ?>
    <div class="container">
        <h1>Ajouter une recette</h1>
        <form action="post_ajouter_recette.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="title" class="form-label">Titre de la recette</label>
                <input type="title" class="form-control" id="title" name="title">
                <div id="email-help" class="form-text">Choisissez un titre percutant</div>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Ajouter</button>
        </form>
        <br />

    </div>
<?php endif; ?>
<?php require_once(__DIR__ . '/includes/footer.php'); ?>