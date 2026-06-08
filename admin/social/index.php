<?php
$page_title = "Réseaux Sociaux - Admin";
require_once '../../config/database.php';
require_once '../auth.php';

requireLogin();
if ($_SESSION['role'] !== 'admin') {
    admin_redirect('dashboard.php');
}

// Get database connection
$database = new Database();
$db = $database->connect();

// Fix: Ensure all main platforms are active (run once to fix existing data)
$db->exec("UPDATE social_media SET is_active = 1 WHERE platform IN ('tiktok', 'instagram', 'facebook')");
$db->exec("UPDATE social_media SET is_active = 0 WHERE platform IN ('twitter', 'youtube')");

// Handle form submission
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_social'])) {
        $id = $_POST['id'];
        $followers = $_POST['followers'];
        $profile_url = $_POST['profile_url'];
        
        try {
            $stmt = $db->prepare("UPDATE social_media SET followers = ?, profile_url = ?, is_active = 1, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
            $result = $stmt->execute([$followers, $profile_url, $id]);
            
            if ($result) {
                $success_message = "Les informations ont été mises à jour avec succès !";
            } else {
                $error_message = "La mise à jour a échoué.";
            }
        } catch (PDOException $e) {
            $error_message = "Erreur SQL : " . $e->getMessage();
        }
    }
    
    if (isset($_POST['update_all'])) {
        $followers = $_POST['followers_all'];
        
        try {
            foreach ($followers as $id => $count) {
                $stmt = $db->prepare("UPDATE social_media SET followers = ? WHERE id = ?");
                $stmt->execute([$count, $id]);
            }
            $success_message = "Tous les compteurs ont été mis à jour avec succès !";
        } catch (PDOException $e) {
            $error_message = "Erreur lors de la mise à jour : " . $e->getMessage();
        }
    }
}

// Get only the 3 main social media platforms
$stmt = $db->query("SELECT * FROM social_media WHERE platform IN ('tiktok', 'instagram', 'facebook') ORDER BY id");
$social_data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate total followers
$total_followers = array_sum(array_column($social_data, 'followers'));

include '../includes/header.php';
?>

<style>
.social-card {
    background: #fff;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    border: 2px solid transparent;
    height: 100%;
}

.social-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(233, 30, 99, 0.15);
    border-color: #E91E63;
}

.social-card.instagram { border-left: 4px solid #E4405F; }
.social-card.facebook { border-left: 4px solid #1877F2; }
.social-card.tiktok { border-left: 4px solid #000000; }

.social-header {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 20px;
}

.social-icon-wrapper {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
}

.instagram .social-icon-wrapper { background: linear-gradient(135deg, #833ab4, #fd1d1d, #fcb045); color: white; }
.facebook .social-icon-wrapper { background: #1877F2; color: white; }
.tiktok .social-icon-wrapper { background: #000000; color: white; }

.social-info h4 { margin: 0; font-size: 1.25rem; font-weight: 600; color: #212121; }
.social-info a { color: #E91E63; font-size: 0.9rem; text-decoration: none; }
.social-info a:hover { text-decoration: underline; }

.follower-count {
    display: flex;
    align-items: baseline;
    gap: 8px;
    margin: 20px 0;
    padding: 16px;
    background: linear-gradient(135deg, #fff5f8 0%, #ffe4ed 100%);
    border-radius: 12px;
    border: 1px solid #ffc1d6;
}

.follower-count i { color: #E91E63; font-size: 1.2rem; }
.follower-count .number { font-size: 2rem; font-weight: 700; color: #E91E63; }
.follower-count .label { color: #666; font-size: 0.9rem; }

.social-actions { display: flex; gap: 12px; }

.btn-pink-outline {
    border: 2px solid #E91E63;
    color: #E91E63;
    background: transparent;
    padding: 8px 20px;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
    flex: 1;
    text-align: center;
}
.btn-pink-outline:hover { background: #E91E63; color: white; }

.btn-delete {
    border: 2px solid #dc3545;
    color: #dc3545;
    background: transparent;
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}
.btn-delete:hover { background: #dc3545; color: white; }

.add-social-card {
    background: linear-gradient(135deg, #fff5f8 0%, #ffe4ed 100%);
    border: 2px dashed #E91E63;
    border-radius: 16px;
    padding: 40px 24px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    min-height: 280px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}
.add-social-card:hover {
    background: linear-gradient(135deg, #ffe4ed 0%, #ffc1d6 100%);
    border-style: solid;
    transform: translateY(-4px);
}
.add-social-card i { font-size: 48px; color: #E91E63; margin-bottom: 16px; }
.add-social-card h5 { color: #E91E63; margin: 0; font-weight: 600; }
.add-social-card p { color: #666; font-size: 0.9rem; margin-top: 8px; }

.header-stats {
    background: linear-gradient(135deg, #E91E63 0%, #C2185B 100%);
    color: white;
    border-radius: 16px;
    padding: 24px 32px;
    margin-bottom: 24px;
}
.header-stats h3 { margin: 0; font-size: 2.5rem; font-weight: 700; }
.header-stats p { margin: 0; opacity: 0.9; }

.modal-content { border-radius: 16px; border: none; }
.modal-header {
    background: linear-gradient(135deg, #E91E63 0%, #C2185B 100%);
    color: white;
    border-radius: 16px 16px 0 0;
}
.modal-header .btn-close { filter: brightness(0) invert(1); }
.form-control:focus { border-color: #E91E63; box-shadow: 0 0 0 0.2rem rgba(233, 30, 99, 0.25); }
.btn-pink {
    background: linear-gradient(135deg, #E91E63 0%, #C2185B 100%);
    border: none;
    color: white;
    padding: 10px 24px;
    border-radius: 8px;
    font-weight: 500;
}
.btn-pink:hover { background: linear-gradient(135deg, #C2185B 0%, #AD1457 100%); color: white; }
</style>

    <!-- Include sidebar -->
    <?php include '../includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h2><i class="fas fa-share-alt me-2" style="color: #E91E63;"></i>Réseaux Sociaux</h2>
            <div>
                <span class="text-muted">Bonjour, </span>
                <strong><?= htmlspecialchars($_SESSION['first_name'] ?? $_SESSION['username']) ?></strong>
            </div>
        </div>
        
        <div class="container-fluid">
            <!-- Header Stats -->
            <div class="header-stats d-flex justify-content-between align-items-center">
                <div>
                    <h3><?= formatFollowers($total_followers) ?></h3>
                    <p class="mb-0"><i class="fas fa-users me-2"></i>Total Followers / Abonnés</p>
                </div>
                <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="fas fa-plus me-2"></i>Ajouter un réseau
                </button>
            </div>

            <!-- Success/Error Messages -->
            <?php if ($success_message): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= $success_message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if ($error_message): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?= $error_message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Social Media Cards -->
            <div class="row g-4">
                <?php foreach ($social_data as $social): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="social-card <?= $social['platform'] ?>">
                            <div class="social-header">
                                <div class="social-icon-wrapper">
                                    <i class="fab fa-<?= $social['platform'] ?>"></i>
                                </div>
                                <div class="social-info">
                                    <h4><?= $social['platform_name'] ?></h4>
                                    <a href="<?= htmlspecialchars($social['profile_url']) ?>" target="_blank">
                                        @<?= $social['platform'] === 'tiktok' ? 'miss_kofi_2025' : 'hadiatoukaba' ?> 
                                        <i class="fas fa-external-link-alt" style="font-size: 0.7rem;"></i>
                                    </a>
                                </div>
                            </div>
                            
                            <div class="follower-count">
                                <i class="fas fa-users"></i>
                                <span class="number"><?= formatFollowers($social['followers']) ?></span>
                                <span class="label">Abonnés</span>
                            </div>
                            
                            <div class="social-actions">
                                <button class="btn-pink-outline" data-bs-toggle="modal" 
                                        data-bs-target="#editModal<?= $social['id'] ?>">
                                    <i class="fas fa-edit me-2"></i>Modifier
                                </button>
                                <button class="btn-delete" onclick="deleteSocial(<?= $social['id'] ?>)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal<?= $social['id'] ?>" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        <i class="fab fa-<?= $social['platform'] ?> me-2"></i>
                                        Modifier <?= $social['platform_name'] ?>
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST">
                                    <div class="modal-body">
                                        <input type="hidden" name="id" value="<?= $social['id'] ?>">
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Nombre de followers</label>
                                            <input type="number" name="followers" class="form-control form-control-lg" 
                                                   value="<?= $social['followers'] ?>" min="0" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">URL du profil</label>
                                            <input type="url" name="profile_url" class="form-control" 
                                                   value="<?= htmlspecialchars($social['profile_url']) ?>">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" name="update_social" class="btn btn-pink">
                                            <i class="fas fa-save me-2"></i>Enregistrer
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <!-- Add New Social Card -->
                <div class="col-md-6 col-lg-4">
                    <div class="add-social-card" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="fas fa-plus-circle"></i>
                        <h5>Ajouter un réseau social</h5>
                        <p>Cliquez pour ajouter un nouveau réseau</p>
                    </div>
                </div>
            </div>

            <!-- Info Card -->
            <div class="card mt-4 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-info bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-info-circle fa-2x text-info"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Mise à jour automatique</h6>
                            <p class="mb-0 text-muted">Les informations affichées sur la page de contact sont automatiquement mises à jour lorsque vous modifiez les valeurs ici.</p>
                        </div>
                        <a href="../contact.html" target="_blank" class="btn btn-outline-primary ms-auto">
                            <i class="fas fa-external-link-alt me-2"></i>Voir la page
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-plus me-2"></i>Ajouter un réseau social
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted">Tous les réseaux sociaux principaux sont déjà configurés.</p>
                <p>Actuellement : TikTok, Instagram et Facebook.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<script>
function deleteSocial(id) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce réseau social ?')) {
        // In a real implementation, this would delete the social media entry
        alert('Fonctionnalité de suppression à venir');
    }
}
</script>

<?php 
// Helper function to get platform colors
function getPlatformColor($platform) {
    $colors = [
        'tiktok' => '#000000',
        'instagram' => '#E4405F',
        'facebook' => '#1877F2'
    ];
    return $colors[$platform] ?? '#E91E63';
}

// Helper function to format numbers
function formatFollowers($num) {
    if ($num >= 1000000) return number_format($num / 1000000, 1) . 'M';
    if ($num >= 1000) return number_format($num / 1000, 1) . 'K';
    return number_format($num);
}

include '../includes/footer.php'; 
?>
