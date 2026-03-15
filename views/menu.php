<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Soloprofit - Gestion de Gains</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css?family=Raleway:400,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../public/bootstrap/css/bootstrap.css" />
    <link rel="stylesheet" href="../public/bootstrap/css/all.min.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    
    <style>
        body { 
            font-family: 'Raleway', sans-serif; 
            background-color: #f4f7f6; 
        }
        
        /* Sidebar Design */
        .sidebar { 
            width: 280px; 
            height: 100vh; 
            position: fixed; 
            top: 0; 
            left: 0; 
            z-index: 100; 
            background: #ffffff; 
            border-right: 1px solid #e0e0e0; 
            box-shadow: 2px 0 5px rgba(0,0,0,0.05);
        }
        
        .main-content { 
            margin-left: 280px; 
            padding: 20px; 
        }
        
        /* Logo Area */
        .logo-wrapper { 
            padding: 25px 20px; 
            text-align: center;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .logo-text { 
            font-weight: 800; 
            font-size: 1.6rem; 
            color: #198754; /* Vert pour le profit */
            text-decoration: none;
            letter-spacing: -1px;
        }
        
        .logo-icon { 
            margin-right: 10px; 
        }

        /* Navigation Links */
        .nav-link { 
            color: #444; 
            padding: 12px 25px; 
            font-weight: 500;
            transition: all 0.2s;
            display: flex;
            align-items: center;
        }
        
        .nav-link i { 
            width: 25px; 
            font-size: 1.1rem;
            margin-right: 12px;
            color: #666;
        }
        
        .nav-link:hover { 
            background-color: #f8f9fa;
            color: #198754;
        }
        
        .nav-link.active { 
            background-color: #e8f5e9; 
            color: #198754 !important; 
            border-right: 4px solid #198754;
        }
        
        .nav-link.active i {
            color: #198754;
        }

        /* Responsive Mobile */
        @media (max-width: 991.98px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; padding-top: 80px; }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark fixed-top d-lg-none shadow">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <a class="navbar-brand fw-bold" href="#">
            <i class="fa fa-arrow-trend-up text-success me-2"></i>Soloprofit
        </a>
    </div>
</nav>

<aside class="sidebar d-none d-lg-block">
    <div class="logo-wrapper">
        <a href="#" class="logo-text">
            <i class="fa fa-arrow-trend-up logo-icon"></i>Soloprofit
        </a>
    </div>

    <div class="p-4 text-center">
        <img src="https://www.w3schools.com/w3images/avatar2.png" class="rounded-circle mb-3 border border-3 border-success p-1" style="width: 70px;">
        <h6 class="mb-0 fw-bold">Mike Ross</h6>
        <small class="text-muted">Particulier / Freelance</small>
        
        <div class="d-flex justify-content-center gap-2 mt-3">
            <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle"><i class="fa fa-envelope"></i></a>
            <a href="#" class="btn btn-sm btn-outline-secondary rounded-circle"><i class="fa fa-user"></i></a>
            <a href="#" class="btn btn-sm btn-outline-danger rounded-circle"><i class="fa fa-power-off"></i></a>
        </div>
    </div>
    
    <nav class="nav flex-column mt-2">
        <small class="px-4 text-uppercase text-muted fw-bold mb-2" style="font-size: 0.7rem;">Principal</small>
        <a class="nav-link active" href="#"><i class="fa fa-house"></i> Tableau de bord</a>
        <a class="nav-link" href="#"><i class="fa fa-list-check"></i> Mes Tâches</a>
        <a class="nav-link" href="#"><i class="fa fa-users"></i> Mes Clients</a>
        
        <small class="px-4 text-uppercase text-muted fw-bold mt-4 mb-2" style="font-size: 0.7rem;">Finances</small>
        <a class="nav-link" href="#"><i class="fa fa-box-open"></i> Ressources & Frais</a>
        <a class="nav-link" href="#"><i class="fa fa-sack-dollar"></i> Analyse des Gains</a>
        
        <small class="px-4 text-uppercase text-muted fw-bold mt-4 mb-2" style="font-size: 0.7rem;">Système</small>
        <a class="nav-link" href="#"><i class="fa fa-gear"></i> Paramètres</a>
    </nav>
</aside>

<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fw-bold text-success"><i class="fa fa-arrow-trend-up me-2"></i>Soloprofit</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">
        <nav class="nav flex-column p-2">
            <a class="nav-link active rounded" href="#"><i class="fa fa-house"></i> Tableau de bord</a>
            <a class="nav-link rounded" href="#"><i class="fa fa-list-check"></i> Mes Tâches</a>
            <a class="nav-link rounded" href="#"><i class="fa fa-users"></i> Mes Clients</a>
            <a class="nav-link rounded" href="#"><i class="fa fa-box-open"></i> Ressources</a>
            <a class="nav-link rounded" href="#"><i class="fa fa-sack-dollar"></i> Gains</a>
        </nav>
    </div>
</div>

<main class="main-content">

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>