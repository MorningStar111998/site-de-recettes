<?php
session_start();

?>



<?php if (!isset($_SESSION['loggedUser'])) : ?>
    <div class="container">

        <form action="submit_login.php" method="POST">
            <!-- Message d'erreur si les données du formulaire ne permettent pas d'identifier l'utilisateur-->
            <?php if (isset($_SESSION["errorMEssage"])) : ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $_SESSION["errorMEssage"]; ?>
                </div>
            <?php endif; ?>
            <!-- Email input -->
            <div data-mdb-input-init class="form-outline mb-4">
                <input name="email" type="email" id="email" placeholder="Email" class="form-control" />
            </div>

            <!-- Password input -->
            <div data-mdb-input-init class="form-outline mb-4">
                <input name="password" type="password" id="password" class="form-control" placeholder="Password" />
            </div>

            <!-- Submit button -->
            <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-block mb-4">Sign in</button>
            <br>
            <?php echo date("l j, y"); ?>


        </form>
    </div>
<?php else : ?>
    <div class="alert alert-success" role="alert">
        <h2>Bienvenue <?php echo $_SESSION['loggedUser']['name'] ?> </h2>
    </div>
<?php endif; ?>
