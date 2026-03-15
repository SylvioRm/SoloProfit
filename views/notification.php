<?php
include_once '../config/conn.php';
include_once '../model/function.php';

// --- LOGIQUE DE TRAITEMENT ---

if (isset($_GET['read_all'])) {
    $conn->query("UPDATE notification SET lu = 1");
    header("Location: notification.php?success=Notifications marquées comme lues.");
    exit();
}

if (isset($_GET['clear_all'])) {
    $conn->query("DELETE FROM notification");
    header("Location: notification.php?success=Historique vidé.");
    exit();
}

if (isset($_GET['delete'])) {
    $id_notif = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM notification WHERE id_notif = ?");
    $stmt->execute([$id_notif]);
    header("Location: notification.php");
    exit();
}

// --- CONFIGURATION DE LA PAGINATION ---
$limit = 10; // Nombre de notifications par page
$page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
if ($page <= 0) $page = 1;
$offset = ($page - 1) * $limit;

// --- FILTRAGE ET COMPTAGE ---
$filter = isset($_GET['type']) ? $_GET['type'] : 'all';
$whereClause = ($filter !== 'all') ? " WHERE type = " . $conn->quote($filter) : "";

// Compter le total pour la pagination
$total_notifs = $conn->query("SELECT COUNT(*) FROM notification $whereClause")->fetchColumn();
$total_pages = ceil($total_notifs / $limit);

// Récupération des notifications avec LIMIT et OFFSET
$queryStr = "SELECT * FROM notification $whereClause ORDER BY date_notif DESC LIMIT $limit OFFSET $offset";
$all_notifs = $conn->query($queryStr)->fetchAll();

include 'entete.php'; 
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h2 class="fw-bold mb-0 text-dark">Centre de Notifications</h2>
            <p class="text-muted small mb-0">Page <?= $page ?> sur <?= max(1, $total_pages) ?> (Total : <?= $total_notifs ?>)</p>
        </div>
        <div class="d-flex gap-2">
            <a href="?read_all=1" class="btn btn-sm btn-light border shadow-sm">
                <i class="fa fa-check-double me-1 text-primary"></i> Tout lire
            </a>
            <a href="?clear_all=1" class="btn btn-sm btn-light border shadow-sm text-danger" onclick="return confirm('Vider l’historique ?')">
                <i class="fa fa-trash-can me-1"></i> Tout effacer
            </a>
        </div>
    </div>

    <div class="d-flex gap-2 mb-3 overflow-auto pb-2">
        <a href="?type=all" class="btn btn-sm <?= $filter == 'all' ? 'btn-dark' : 'btn-outline-secondary' ?> rounded-pill">Toutes</a>
        <a href="?type=danger" class="btn btn-sm <?= $filter == 'danger' ? 'btn-danger' : 'btn-outline-danger' ?> rounded-pill">Urgents</a>
        <a href="?type=success" class="btn btn-sm <?= $filter == 'success' ? 'btn-success' : 'btn-outline-success' ?> rounded-pill">Succès</a>
        <a href="?type=warning" class="btn btn-sm <?= $filter == 'warning' ? 'btn-warning' : 'btn-outline-warning' ?> rounded-pill">Alertes</a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-0">
            <?php if (empty($all_notifs)) : ?>
                <div class="text-center py-5">
                    <i class="fa fa-bell-slash fa-3x text-light mb-3"></i>
                    <p class="text-muted">Aucune notification.</p>
                </div>
            <?php else : ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($all_notifs as $n) : ?>
                        <?php 
                            $icon = 'info-circle'; $color = $n['type'] ?: 'info';
                            if($n['type'] == 'danger') $icon = 'triangle-exclamation';
                            if($n['type'] == 'success') $icon = 'circle-check';
                            if($n['type'] == 'warning') $icon = 'bell';
                        ?>
                        <div class="list-group-item list-group-item-action p-3 <?= $n['lu'] == 0 ? 'bg-light border-start border-primary border-4' : '' ?>">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-<?= $color ?> bg-opacity-10 text-<?= $color ?> d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fa fa-<?= $icon ?>"></i>
                                    </div>
                                    <div>
                                        <div class="text-dark <?= $n['lu'] == 0 ? 'fw-bold' : '' ?>"><?= htmlspecialchars($n['message']) ?></div>
                                        <small class="text-muted">Le <?= date('d/m/Y à H:i', strtotime($n['date_notif'])) ?></small>
                                    </div>
                                </div>
                                <a href="?delete=<?= $n['id_notif'] ?>&p=<?= $page ?>&type=<?= $filter ?>" class="btn btn-link text-muted p-0 ms-3 btn-delete"><i class="fa fa-xmark"></i></a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($total_pages > 1) : ?>
    <nav>
        <ul class="pagination pagination-sm justify-content-center">
            <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                <a class="page-link" href="?p=<?= $page - 1 ?>&type=<?= $filter ?>">Précédent</a>
            </li>
            <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
                <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                    <a class="page-link" href="?p=<?= $i ?>&type=<?= $filter ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                <a class="page-link" href="?p=<?= $page + 1 ?>&type=<?= $filter ?>">Suivant</a>
            </li>
        </ul>
    </nav>
    <?php endif; ?>
</div>

<style>
    .border-4 { border-left-width: 4px !important; }
    .btn-delete:hover { color: #dc3545 !important; }
    .pagination .page-link { color: #198754; border-radius: 5px; margin: 0 2px; }
    .pagination .active .page-link { background-color: #198754; border-color: #198754; color: white; }
</style>

<?php include 'pied.php'; ?>