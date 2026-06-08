<?php
$page_title = "Messages - Admin";
require_once '../../config/database.php';
require_once '../auth.php';

requireLogin();

// Get database connection
$database = new Database();
$db = $database->connect();

// Get filter parameters
$filter_type = isset($_GET['type']) ? $_GET['type'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build query
$query = "SELECT * FROM messages WHERE 1=1";
$params = [];

if ($filter_type) {
    $query .= " AND type = :type";
    $params[':type'] = $filter_type;
}

if ($filter_status) {
    $query .= " AND status = :status";
    $params[':status'] = $filter_status;
}

if ($search) {
    $query .= " AND (first_name LIKE :search OR last_name LIKE :search OR email LIKE :search OR subject LIKE :search OR message LIKE :search)";
    $params[':search'] = "%$search%";
}

$query .= " ORDER BY created_at DESC";

$stmt = $db->prepare($query);
$stmt->execute($params);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get statistics
$stats = [
    'total' => $db->query("SELECT COUNT(*) FROM messages")->fetchColumn(),
    'new' => $db->query("SELECT COUNT(*) FROM messages WHERE status = 'new'")->fetchColumn(),
    'general' => $db->query("SELECT COUNT(*) FROM messages WHERE type = 'general'")->fetchColumn(),
    'partnership' => $db->query("SELECT COUNT(*) FROM messages WHERE type = 'partnership'")->fetchColumn()
];

include '../includes/header.php';
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>

    <!-- Include sidebar -->
    <?php include '../includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h2><i class="fas fa-envelope me-2" style="color: #E91E63;"></i>Messages</h2>
            <div>
                <span class="text-muted">Bonjour, </span>
                <strong><?= htmlspecialchars($_SESSION['first_name'] ?? $_SESSION['username']) ?></strong>
            </div>
        </div>
        
        <div class="container-fluid">
            <div class="row mb-4">
                <div class="col">
                    <h1 class="section-title">Gestion des Messages</h1>
                    <p class="text-muted">
                        <?= $is_admin ? 'Consultez et gérez les messages reçus' : 'Consultez les messages reçus (lecture seule)' ?>
                    </p>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm" style="border-left: 4px solid #E91E63 !important;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Total Messages</h6>
                                    <h3 class="mb-0"><?= $stats['total'] ?></h3>
                                </div>
                                <div class="bg-primary bg-opacity-10 p-3 rounded">
                                    <i class="fas fa-envelope fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm" style="border-left: 4px solid #dc3545 !important;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Non lus</h6>
                                    <h3 class="mb-0"><?= $stats['new'] ?></h3>
                                </div>
                                <div class="bg-danger bg-opacity-10 p-3 rounded">
                                    <i class="fas fa-bell fa-2x text-danger"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm" style="border-left: 4px solid #17a2b8 !important;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Messages Généraux</h6>
                                    <h3 class="mb-0"><?= $stats['general'] ?></h3>
                                </div>
                                <div class="bg-info bg-opacity-10 p-3 rounded">
                                    <i class="fas fa-comment fa-2x text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card border-0 shadow-sm" style="border-left: 4px solid #28a745 !important;">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted mb-1">Partenariats</h6>
                                    <h3 class="mb-0"><?= $stats['partnership'] ?></h3>
                                </div>
                                <div class="bg-success bg-opacity-10 p-3 rounded">
                                    <i class="fas fa-handshake fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select">
                                <option value="">Tous les types</option>
                                <option value="general" <?= $filter_type == 'general' ? 'selected' : '' ?>>Messages Généraux</option>
                                <option value="partnership" <?= $filter_type == 'partnership' ? 'selected' : '' ?>>Partenariats</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Statut</label>
                            <select name="status" class="form-select">
                                <option value="">Tous les statuts</option>
                                <option value="new" <?= $filter_status == 'new' ? 'selected' : '' ?>>Non lu</option>
                                <option value="read" <?= $filter_status == 'read' ? 'selected' : '' ?>>Lu</option>
                                <option value="replied" <?= $filter_status == 'replied' ? 'selected' : '' ?>>Répondu</option>
                                <option value="archived" <?= $filter_status == 'archived' ? 'selected' : '' ?>>Archivé</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Recherche</label>
                            <input type="text" name="search" class="form-control" placeholder="Nom, email, sujet..." value="<?= htmlspecialchars($search) ?>">
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-2"></i>Filtrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Messages List -->
            <div class="card">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Liste des Messages</h5>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($messages)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Aucun message trouvé</h5>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50px;"></th>
                                        <th>Expéditeur</th>
                                        <th>Type</th>
                                        <th>Sujet/Description</th>
                                        <th>Date</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($messages as $message): ?>
                                        <tr class="<?= $message['status'] == 'new' ? 'table-warning' : '' ?>">
                                            <td class="text-center">
                                                <?php if ($message['status'] == 'new'): ?>
                                                    <i class="fas fa-envelope text-warning"></i>
                                                <?php elseif ($message['status'] == 'read'): ?>
                                                    <i class="fas fa-envelope-open text-secondary"></i>
                                                <?php elseif ($message['status'] == 'replied'): ?>
                                                    <i class="fas fa-reply text-success"></i>
                                                <?php else: ?>
                                                    <i class="fas fa-archive text-muted"></i>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <strong><?= htmlspecialchars($message['first_name'] . ' ' . $message['last_name']) ?></strong>
                                                <br>
                                                <small class="text-muted"><?= htmlspecialchars($message['email']) ?></small>
                                                <?php if ($message['phone']): ?>
                                                    <br>
                                                    <small class="text-muted"><i class="fas fa-phone me-1"></i><?= htmlspecialchars($message['phone']) ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($message['type'] == 'general'): ?>
                                                    <span class="badge bg-info">Message</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success">Partenariat</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($message['type'] == 'general'): ?>
                                                    <?= htmlspecialchars($message['subject']) ?>
                                                <?php else: ?>
                                                    <strong><?= htmlspecialchars($message['company_name']) ?></strong>
                                                    <br>
                                                    <small class="text-muted"><?= htmlspecialchars($message['partnership_type']) ?></small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?= date('d/m/Y H:i', strtotime($message['created_at'])) ?>
                                            </td>
                                            <td>
                                                <?php if ($message['status'] == 'new'): ?>
                                                    <span class="badge bg-warning">Non lu</span>
                                                <?php elseif ($message['status'] == 'read'): ?>
                                                    <span class="badge bg-secondary">Lu</span>
                                                <?php elseif ($message['status'] == 'replied'): ?>
                                                    <span class="badge bg-success">Répondu</span>
                                                <?php else: ?>
                                                    <span class="badge bg-dark">Archivé</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="view.php?id=<?= $message['id'] ?>" class="btn btn-sm btn-primary me-1" title="Voir">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <?php if ($is_admin && $message['status'] != 'archived'): ?>
                                                    <a href="archive.php?id=<?= $message['id'] ?>" class="btn btn-sm btn-secondary" title="Archiver" onclick="return confirm('Archiver ce message ?');">
                                                        <i class="fas fa-archive"></i>
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
