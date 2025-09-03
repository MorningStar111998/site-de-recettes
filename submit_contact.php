<?php session_start(); ?>

<?php require_once(__DIR__ . '/includes/header.php')  ?>

<h1>Thank you for your message !</h1>

<div class="card">
    <?php
    $get_data = $_POST;

    if (
        !isset($get_data)
        || !filter_var($get_data['email'], FILTER_VALIDATE_EMAIL)
        || empty($get_data['message'])
        || trim($get_data['message']) === ''
    ) {
        echo 'You need a valid email and a non empty message to submit the form';
        return;
    }


    if (isset($_FILES['fichier_supp']) && $_FILES['fichier_supp']['error'] == 0) {
        if ($_FILES['fichier_supp']['size'] > 1000000) {
            echo "L'envoi du fichier n'a pas pu être effectué, erreur ou image trop volumineuse";
            return;
        }

        $fileInfo = pathinfo($_FILES['fichier_supp']['name']);
        $extension = $fileInfo['extension'];
        $allowedExtensions = ['jpg', 'jpeg', 'gif', 'png'];

        if (!in_array($extension, $allowedExtensions)) {
            echo "L'envoi n'a pas pu être effectuée, l'entension {$extension} n'set pas autorisé";
        };

        $path = __DIR__ . '/uploads/';
        if (!is_dir($path)) {
            echo "L'envoie n'a pas pu être effectuée, le dossier uploads est manquant";
        }

        move_uploaded_file($_FILES['fichier_supp']['tmp_name'], $path . basename($_FILES['fichier_supp']['name']));
    }

    ?>

    <div class="card-body">
        <h5 class="card-title">Summary of your information</h5>
        <p class="card-text"><b>Email</b> : <?php echo $_POST['email']; ?></p>
        <p class="card-text"><b>Nom</b> : <?php echo $_POST['nom']; ?></p>
        <p class="card-text"><b>Prénom</b> : <?php echo $_POST['prenom']; ?></p>
        <p class="card-text"><b>Message</b> : <?php echo $_POST['message']; ?></p>
    </div>
</div>