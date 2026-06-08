<?php
$page_title = "Voir Message - Admin";
require_once '../../config/database.php';
require_once '../auth.php';

requireLogin();

// Get message ID
$message_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$message_id) {
    header('Location: index.php');
    exit();
}

// Get database connection
$database = new Database();
$db = $database->connect();

// Get message details
$stmt = $db->prepare("SELECT * FROM messages WHERE id = ?");
$stmt->execute([$message_id]);
$message = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$message) {
    header('Location: index.php');
    exit();
}

// Mark as read if it's new
if ($message['status'] == 'new') {
    $update = $db->prepare("UPDATE messages SET status = 'read', read_at = CURRENT_TIMESTAMP WHERE id = ?");
    $update->execute([$message_id]);
    $message['status'] = 'read';
}

include '../includes/header.php';
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>

    <!-- Include sidebar -->
    <?php include '../includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h2><i class="fas fa-envelope me-2" style="color: #E91E63;"></i>Voir le Message</h2>
            <div>
                <span class="text-muted">Bonjour, </span>
                <strong><?= htmlspecialchars($_SESSION['first_name'] ?? $_SESSION['username']) ?></strong>
            </div>
        </div>
        
        <div class="container-fluid">
            <div class="row mb-4">
                <div class="col">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Messages</a></li>
                            <li class="breadcrumb-item active">Message #<?= $message_id ?></li>
                        </ol>
                    </nav>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <!-- Message Details Card -->
                    <div class="card mb-4">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="mb-0">
                                    <?php if ($message['type'] == 'general'): ?>
                                        <i class="fas fa-comment me-2 text-info"></i><?= htmlspecialchars($message['subject']) ?>
                                    <?php else: ?>
                                        <i class="fas fa-handshake me-2 text-success"></i>Proposition de Partenariat
                                    <?php endif; ?>
                                </h5>
                            </div>
                            <div>
                                <?php if ($message['status'] == 'new'): ?>
                                    <span class="badge bg-warning">Non lu</span>
                                <?php elseif ($message['status'] == 'read'): ?>
                                    <span class="badge bg-secondary">Lu</span>
                                <?php elseif ($message['status'] == 'replied'): ?>
                                    <span class="badge bg-success">Répondu</span>
                                <?php else: ?>
                                    <span class="badge bg-dark">Archivé</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <h6 class="text-muted mb-2">Message</h6>
                                <div class="p-3 bg-light rounded">
                                    <?= nl2br(htmlspecialchars($message['message'])) ?>
                                </div>
                            </div>

                            <?php if ($message['type'] == 'partnership'): ?>
                                <hr class="my-4">
                                <h6 class="text-muted mb-3">Détails du Partenariat</h6>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <strong>Type:</strong>
                                        <p><?= htmlspecialchars($message['partnership_type']) ?></p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <strong>Budget estimé:</strong>
                                        <p><?= htmlspecialchars($message['budget_range'] ?: 'Non spécifié') ?></p>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="mt-4">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    Reçu le <?= date('d/m/Y à H:i', strtotime($message['created_at'])) ?>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Contact Information Card -->
                    <div class="card mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0"><i class="fas fa-user me-2"></i>Informations de Contact</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <strong>Nom:</strong>
                                <p><?= htmlspecialchars($message['first_name'] . ' ' . $message['last_name']) ?></p>
                            </div>
                            <div class="mb-3">
                                <strong>Email:</strong>
                                <p>
                                    <a href="mailto:<?= htmlspecialchars($message['email']) ?>">
                                        <?= htmlspecialchars($message['email']) ?>
                                    </a>
                                </p>
                            </div>
                            <?php if ($message['phone']): ?>
                                <div class="mb-3">
                                    <strong>Téléphone:</strong>
                                    <p>
                                        <a href="tel:<?= htmlspecialchars($message['phone']) ?>">
                                            <i class="fas fa-phone me-1"></i><?= htmlspecialchars($message['phone']) ?>
                                        </a>
                                    </p>
                                </div>
                            <?php endif; ?>

                            <?php if ($message['type'] == 'partnership'): ?>
                                <hr>
                                <div class="mb-3">
                                    <strong>Entreprise:</strong>
                                    <p><?= htmlspecialchars($message['company_name']) ?></p>
                                </div>
                                <?php if ($message['company_website']): ?>
                                    <div class="mb-3">
                                        <strong>Site web:</strong>
                                        <p>
                                            <a href="<?= htmlspecialchars($message['company_website']) ?>" target="_blank">
                                                <i class="fas fa-external-link-alt me-1"></i><?= htmlspecialchars($message['company_website']) ?>
                                            </a>
                                        </p>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Actions Card -->
                    <div class="card">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="mailto:<?= htmlspecialchars($message['email']) ?>?subject=Re: <?= urlencode($message['subject'] ?: 'Votre message') ?>" class="btn btn-success">
                                    <i class="fas fa-reply me-2"></i>Répondre par Email
                                </a>

                                <?php if ($is_admin): ?>
                                    <?php if ($message['status'] != 'replied'): ?>
                                        <a href="mark_replied.php?id=<?= $message_id ?>" class="btn btn-outline-success">
                                            <i class="fas fa-check me-2"></i>Marquer comme Répondu
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($message['status'] != 'archived'): ?>
                                        <a href="archive.php?id=<?= $message_id ?>" class="btn btn-outline-secondary" onclick="return confirm('Archiver ce message ?');">
                                            <i class="fas fa-archive me-2"></i>Archiver
                                        </a>
                                    <?php else: ?>
                                        <a href="unarchive.php?id=<?= $message_id ?>" class="btn btn-outline-primary">
                                            <i class="fas fa-inbox me-2"></i>Désarchiver
                                        </a>
                                    <?php endif; ?>

                                    <hr>

                                    <a href="delete.php?id=<?= $message_id ?>" class="btn btn-outline-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce message ? Cette action est irréversible.');">
                                        <i class="fas fa-trash me-2"></i>Supprimer
                                    </a>
                                <?php else: ?>
                                    <div class="alert alert-info mb-0">
                                        Mode lecture seule: seules la consultation et la réponse email sont autorisées.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
