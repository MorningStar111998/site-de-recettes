<?php require_once(__DIR__ . '/includes/header.php'); ?>
<?php require_once(__DIR__ . '/includes/login.php'); ?>
<?php if (isset($_SESSION['loggedUser'])) : ?>
<div class="container">
    <h1>Contactez nous</h1>
    <form action="submit_contact.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" aria-describedby="email-help">
            <div id="email-help" class="form-text">Nous ne revendrons pas votre email.</div>
        </div>
        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="nom" class="form-control" id="nom" name="nom" aria-describedby="nom-help">
            <div id="nom-help" class="form-text">Nous ne revendrons pas votre nom.</div>
        </div>
        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="prenom" class="form-control" id="prenom" name="prenom" aria-describedby="prenom-help">
            <div id="prenom-help" class="form-text">Nous ne revendrons pas votre prenom.</div>
        </div>
        <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea name="message" id="message" class="form-control"></textarea>
            <div id="message-help" class="form-text">Nous ne revendrons pas votre message.</div>
        </div>
        <div class="mb-3">
            <input class="form-control" type="file" name="fichier_supp" id="fichier_supp">
        </div>
        <button type="submit" class="btn btn-primary">Envoyer</button>
    </form>
    <br />

</div>
<?php endif; ?>
<?php require_once(__DIR__ . '/includes/footer.php'); ?>