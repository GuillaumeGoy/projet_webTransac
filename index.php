<?php 
$nomProjet = 'Esport Manager';
$websiteName = "Battle taker";
$auteur = 'Guillaume Goyette';
$versionPhp = PHP_VERSION;
$accountName = "NotLoggedIn";


?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title><?= htmlspecialchars($websiteName)?></title>
        <link rel="stylesheet" href="css/main.css">
    </head>
    <body>
    <div>
        <div class="header-main">
            <div class="titleCard">
                <h1 class="main-title"><?php echo $websiteName;?></h1>
                <p class="under-title">Esport info</p>
            </div>
            <div class="profile-N-Login">
                <div class=user-status-menu>
                    <p>Account name here</p>
                </div>
                <div class=login-Logout>
                    <p>login/logout</p>
                </div>
            </div>
        </div>
    </div>
    <div class="footer">
    <p>Projet : <?php echo $nomProjet; ?></p>
    <p>Version PHP de XAMPP : <?php echo $versionPhp; ?></p>
    <p>Createur : <?php echo $auteur;?></p>
    
    </div>
    </body>
</html>