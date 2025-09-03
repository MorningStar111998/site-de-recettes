<?php 
session_start();
// require_once(__DIR__ . '/config/variables.php');
require_once(__DIR__ . '/config/functions.php');
require_once(__DIR__ . '/includes/mysql.php');

$usersStmt = $mysqlClient->prepare("SELECT * FROM users");
$usersStmt->execute();
$users = $usersStmt->fetchAll();
?>
<?php
$postData = $_POST;

if (isset($postData['email']) && isset($postData['password'])) {
    if (!filter_var($postData['email'], FILTER_VALIDATE_EMAIL)) {
        $errorMEssage = "Il faut un email valide pour soumettre le formulaire";
    } else {
        foreach ($users as $user) {
            if ($user['email'] === $postData['email'] && $user['password'] === $postData['password']) {
                $_SESSION['loggedUser'] = ['email' => $user['email'], 'name' => $user['full_name'], 'id' => $user['id']];
                break;
            }
        }
        
        
        if (!isset($_SESSION['loggedUser'])) {
            $_SESSION["errorMEssage"] = sprintf('Les informations envoyées ne permettent pas de vous identifier : (%s, %s)', $postData['email'], strip_tags($postData['password']));
        }
    }
}

header('Location: index.php');