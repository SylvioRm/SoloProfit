<?php
    // 1. Démarrer la session en premier (Indispensable pour $_SESSION)
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // 2. Inclure les fichiers de configuration et fonctions
    include_once '../config/conn.php';
    include_once '../model/function.php';

    // 3. Vérifier l'authentification
    if (!isset($_SESSION['nom_utilisateur'])) {
        header("Location: connexion.php");
        exit();
    }

    // 4. Exécuter le Cron des notifications (après session_start)
    if (!isset($_SESSION['last_cron_check']) || $_SESSION['last_cron_check'] != date('Y-m-d')) {
        // On vérifie si le fichier existe avant de l'inclure pour éviter une erreur fatale
        if (file_exists('../model/cron_notification.php')) {
            include_once '../model/cron_notification.php';
        }
        $_SESSION['last_cron_check'] = date('Y-m-d');
    }

    // 5. Calcul du nombre de notifications non lues
    $countNotif = 0;
    try {
        $stmtNotif = $conn->query("SELECT COUNT(*) FROM notification WHERE lu = 0");
        $countNotif = $stmtNotif->fetchColumn();
    } catch (Exception $e) {
        $countNotif = 0; 
    }

    $config = getParametres($conn); 
    $theme = $config['theme'] ?? 'light'; 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        Soloprofit - <?php echo ucfirst(str_replace(".php", "", basename($_SERVER['PHP_SELF']))); ?>
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../public/css/style.css" />
    
    <style>
        body { background-color: #f4f7f6; font-family: 'Raleway', sans-serif; }
        .sidebar { width: 280px; height: 100vh; position: fixed; top: 0; left: 0; z-index: 100; background: #ffffff; border-right: 1px solid #e0e0e0; }
        .top-header { margin-left: 280px; background: #ffffff; height: 70px; padding: 0 30px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #dee2e6; position: sticky; top: 0; z-index: 99; }
        .main-content { margin-left: 280px; padding: 30px; min-height: calc(100vh - 70px); }
        .logo-wrapper { padding: 25px 20px; text-align: center; border-bottom: 1px solid #f0f0f0; }
        .logo-text { font-weight: 800; font-size: 1.6rem; color: #198754; text-decoration: none; }
        .nav-link { color: #444; padding: 12px 25px; font-weight: 500; display: flex; align-items: center; justify-content: space-between; transition: 0.2s; border-right: 4px solid transparent; }
        .nav-link div { display: flex; align-items: center; }
        .nav-link i { width: 25px; margin-right: 12px; color: #666; }
        .nav-link:hover, .nav-link.active { background-color: #e8f5e9; color: #198754 !important; border-right: 4px solid #198754; }
        .nav-link.active i { color: #198754; }
        .badge-notif { font-size: 0.7rem; padding: 0.35em 0.65em; }
        @media (max-width: 991.98px) { .sidebar { display: none; } .top-header, .main-content { margin-left: 0; } } 

        /* body .dark, 
        body .dark .min-h-screen,
        body .dark .main-content { 
            background-color: #121212 !important; 
            color: #e0e0e0 !important; 
        }

        /* 2. Menu Latéral (Sidebar) */
        /* body .dark .sidebar {
            background-color: #1a1a1a !important;
            border-right: 1px solid #333 !important;
        }

        body .dark .sidebar .logo-wrapper {
            border-bottom: 1px solid #333 !important;
        }

        body .dark .sidebar .nav-link {
            color: #b0b0b0 !important;
        }

        body .dark .sidebar .nav-link i {
            color: #888 !important;
        }

        body .dark .sidebar .nav-link:hover,
        body .dark .sidebar .nav-link.active {
            background-color: #2d2d2d !important;
            color: #ffffff !important;
        }

        body .dark .sidebar .nav-link.active i {
            color: #0d6efd !important;
        }

        body .dark .sidebar .text-muted {
            color: #666 !important; 
        } */

        /* 3. Barre Supérieure (Top Header) */
        /* body .dark .top-header {
            background-color: #1a1a1a !important;
            border-bottom: 1px solid #333 !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.5) !important;
        }

        body .dark .top-header button,
        body .dark .top-header .text-gray-500 {
            background-color: transparent !important;
            color: #e0e0e0 !important;
            border-color: #444 !important;
        } */

        /* 4. Cartes, Tableaux et Contenus */
        /* body .dark.card { 
            background-color: #1e1e1e !important; 
            border: 1px solid #333 !important; 
            color: white !important; 
        }

        body .dark .card-header, 
        body .dark .card-footer { 
            background-color: #252525 !important; 
            border-bottom: 1px solid #333 !important;
            color: white !important; 
        }

        body .dark table { 
            color: #e0e0e0 !important; 
            border-color: #333 !important;
        }

        body .dark table th { 
            background-color: #252525 !important; 
            color: #ffffff !important;
            border-color: #333 !important;
        }

        body .dark .table-hover tbody tr:hover { 
            background-color: #2d2d2d !important; 
            color: #615d5d !important;
        } */

        /* 5. Éléments Spécifiques (Inputs et Dropdowns) */
        /* body .dark input, 
        body .dark select, 
        body .dark textarea, 
        body .dark img { 
            background-color: #2b2b2b !important; 
            border-color: #444 !important; 
            color: white !important; 
        }

        body .dark .list-group-item { 
            background-color: #2b2b2b !important; 
            border-color: #444 !important; 
            color: white !important; 
        }

        .dark-theme .rounded-circle {
            background-color: #444 !important; 
            border-color:  #2b2b2b !important; 
            color: white !important; 
        }


        body .dark .text-dark { 
            color: #747272 !important; 
        }

        body .dark .text-xl { 
            color: #ededed !important; 
        }

        body .dark .text-lg,
        body .dark .text-sm { 
            color: #e0e0e0 !important; 
        }

        body .dark .dropdown-menu {
            background-color: #1e1e1e !important;
            border: 1px solid #444 !important;
            box-shadow: 0 10px 15px rgba(0,0,0,0.5) !important;
        }

        body .dark .bg-white {
            background-color: #1e1e1e !important;
            border: 1px solid #444 !important;
            box-shadow: 0 10px 15px rgba(0,0,0,0.5) !important;
        }

        body .dark .dropdown-item {
            color: #e0e0e0 !important;
        }

        body .dark .dropdown-item:hover {
            background-color: #333 !important;
        }

        body .dark .btn-outline-dark {
            background-color: #747272 !important;
            color: #c6c2c2 !important; 
        }

        body .dark .dropdown-divider {
            border-top: 1px solid #444 !important;
        } */

        /* Menu Mobile (Responsif) */
        /* body .dark .sm\:hidden.bg-white {
            background-color: #1a1a1a !important;
            border-top: 1px solid #333 !important;
        } */ 

             /* --- STYLE DU MODE SOMBRE --- */
        body.dark { 
            background-color: #1a1d21 !important; 
            color: #e9ecef !important; 
        }
        
        /* Sidebar Sombre */
          body.dark .sidebar { 
            background: #212529 !important; 
            border-right: 1px solid #343a40; 
        } 
        body.dark .nav-link { color: #ced4da; }
        body.dark .nav-link:hover, body.dark .nav-link.active { 
            background-color: #2c3136; 
            color: #4ade80 !important; 
        }  
        
        /* Header Sombre */
         body.dark .top-header { 
            background: #212529 !important; 
            border-bottom: 1px solid #343a40; 
            color: white; 
        }
        body.dark .top-header h4 { color: white !important; } 

        /* Cartes et Tableaux Sombres */
         body.dark .card { 
            background-color: #2c3136 !important; 
            color: white !important;
            border: 1px solid #3d4248 !important;
        }
        body.dark .card-header { background-color: #2c3136 !important; border-bottom: 1px solid #3d4248; color: #4ade80 !important; }
        body.dark .table { color: #dee2e6 !important; }
        body.dark .table thead { background-color: #343a40 !important; }
        body.dark .table-hover tbody tr:hover { background-color: #3d4248 !important; color: white; } 
        
        /* Inputs Sombres */
         body.dark .form-control, body.dark .form-select {
            background-color: #343a40 !important;
            border-color: #495057 !important;
            color: white !important;
        }
        body.dark .form-label, body.dark h2, body.dark p{
           color: white !important;
        }

        body.dark .rounded {
            background-color: #343a40 !important;
            border-color: #495057 !important;
            color: white !important;
        }

        body.dark .rounded small,.rounded span{
            color: white !important;
        }  


    </style>
</head>
<body class="<?= $theme ?>">
 
<aside class="sidebar d-none d-lg-block">
    <div class="logo-wrapper">
        <a href="dashboard.php" class="logo-text">
            <i class="fa fa-arrow-trend-up"></i> Soloprofit
        </a>
    </div>
    
    <nav class="nav flex-column mt-2">
        <?php $current_file = basename($_SERVER['PHP_SELF']); ?>

        <small class="px-4 text-uppercase text-muted fw-bold mb-2" style="font-size: 0.7rem;">Analyses</small>
        <a class="nav-link <?php echo $current_file == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
            <div><i class="fa fa-chart-pie"></i> Tableau de bord</div>
        </a>
        <a class="nav-link <?php echo $current_file == 'consommation.php' ? 'active' : ''; ?>" href="consommation.php">
            <div><i class="fa fa-box-open"></i> Consommations & Frais</div>
        </a>

        <small class="px-4 text-uppercase text-muted fw-bold mt-4 mb-2" style="font-size: 0.7rem;">Activité</small>
        <a class="nav-link <?php echo $current_file == 'tache.php' ? 'active' : ''; ?>" href="tache.php">
            <div><i class="fa fa-list-check"></i> Mes Tâches</div>
        </a>

        <small class="px-4 text-uppercase text-muted fw-bold mt-4 mb-2" style="font-size: 0.7rem;">Données</small>
        <a class="nav-link <?php echo $current_file == 'client.php' ? 'active' : ''; ?>" href="client.php">
            <div><i class="fa fa-users"></i> Mes Clients</div>
        </a>
        <a class="nav-link <?php echo $current_file == 'categorie.php' ? 'active' : ''; ?>" href="categorie.php">
            <div><i class="fa fa-layer-group"></i> Catégories</div>
        </a>

        <small class="px-4 text-uppercase text-muted fw-bold mt-4 mb-2" style="font-size: 0.7rem;">Finances</small>
        <a class="nav-link <?php echo $current_file == 'ressource.php' ? 'active' : ''; ?>" href="ressource.php">
            <div><i class="fa fa-box"></i> Ressources</div>
        </a>
        <a class="nav-link <?php echo $current_file == 'achat.php' ? 'active' : ''; ?>" href="achat.php">
            <div><i class="fa fa-shopping-cart"></i> Mes Achats</div>
        </a>

        <small class="px-4 text-uppercase text-muted fw-bold mt-4 mb-2" style="font-size: 0.7rem;">Système</small>
        <a class="nav-link <?php echo ($current_file == 'notification.php') ? 'active' : ''; ?>" href="notification.php">
            <div><i class="fa fa-bell"></i> Notifications</div>
            <?php if ($countNotif > 0): ?>
                <span class="badge rounded-pill bg-danger badge-notif"><?= $countNotif ?></span>
            <?php endif; ?>
        </a>
        <a class="nav-link <?php echo $current_file == 'parametre.php' ? 'active' : ''; ?>" href="parametre.php">
            <div><i class="fa fa-gear"></i> Paramètres</div>
        </a>
    </nav>
</aside>

<header class="top-header shadow-sm">
    <div class="d-flex align-items-center">
        <button class="btn d-lg-none me-3" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
            <i class="fa fa-bars fa-lg"></i>
        </button>
        <h4 class="mb-0 fw-bold text-dark text-capitalize">
            <?php 
                $title = str_replace(".php", "", basename($_SERVER['PHP_SELF'])); 
                echo ($title == 'achat') ? 'Mes Achats' : $title;
            ?>
        </h4>
    </div>
    
    <div class="dropdown">
        <button class="d-flex btn btn-light border-0 dropdown-toggle fw-bold align-items-center" type="button" data-bs-toggle="dropdown">
            <h6 class="mb-0 fw-bold"><i class="fa fa-user-circle me-2 fs-5"></i><?= $_SESSION['nom_utilisateur'] ?? 'Utilisateur' ?></h6>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
            <li><a class="dropdown-item" href="profil.php"><i class="fa fa-user me-2"></i>Profil</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <a class="dropdown-item text-danger" href="../model/logout.php"><i class="fa fa-power-off me-2"></i>Déconnexion</a>
            </li>
        </ul>
    </div>
</header>

<main class="main-content">