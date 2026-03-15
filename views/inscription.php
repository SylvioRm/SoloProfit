<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css?family=Raleway:400,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../public/css/style.css" />
    <link rel="stylesheet" href="../public/bootstrap/css/bootstrap.css" />
    <link rel="stylesheet" href="../public/bootstrap/css/all.min.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>S'inscrire</title>
    <style>
        .logo-wrapper { padding: 25px 20px; text-align: center; border-bottom: 1px solid #f0f0f0; }
        .logo-text { font-weight: 800; font-size: 1.6rem; color: #198754; text-decoration: none; }
    </style>
</head>
<body>
    <div class="d-flex justify-content-center align-items-center vh-100">          
        <form class="shadow w-25 p-3" action="../model/inscription.php" method="post">
            <div class="logo-wrapper">
                <a href="#" class="logo-text">
                    <i class="fa fa-arrow-trend-up"></i> Soloprofit
                </a>
            </div> 
            <?php if(isset($_GET['error'])){ ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $_GET['error']; ?>
                </div>
            <?php } ?>
            <?php if(isset($_GET['success'])){ ?>
                <div class="alert alert-success" role="alert">
                    <?php echo $_GET['success']; ?>
                </div>
            <?php } ?>

            <div class="mb-3">
                <label class="form-label">Nom d'utilisateur</label>
                <input type="text" class="form-control" name="nom">
            </div>

            <div class="mb-3">
                <label class="form-label">Mot de passe</label>
                <input type="password" class="form-control" name="pass">
            </div>

            <div class="mb-3">
                <label class="form-label">Valider mot de passe</label>
                <input type="password" class="form-control" name="pass-confirm">
            </div>

            <div class="mt-3">
                <button type="submit" name="valider" class="btn btn-outline-primary col-12 mb-3">S'inscrire</button>
                <a href="connexion.php" class="link-secondary d-flex justify-content-center">Se connecter</a>
            </div>
        </form>
    </div>
</body>
</html>