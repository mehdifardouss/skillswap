<?php 
session_start();

require_once __DIR__ .'/../config/database.php';

//-------------------------------------------------------------------STATESTIQUE

$sql = "SELECT COUNT(*) FROM utilisateurs";
$stmt = $pdo->query($sql);
$nombre_utilisateurs = $stmt->fetchColumn();

$sql = "SELECT COUNT(*) FROM utilisateurs WHERE role_etulisateure = 'admin'";
$stmt = $pdo->query($sql);
$nombre_admins = $stmt->fetchColumn();

$sql = "SELECT COUNT(*) FROM utilisateurs WHERE is_active = TRUE";
$stmt = $pdo->query($sql);
$nombre_actifs = $stmt->fetchColumn();

$sql = "SELECT COUNT(*) FROM utilisateurs WHERE is_banned = TRUE ";
$stmt = $pdo->query($sql);
$nombre_banni = $stmt->fetchColumn();

//------------------------------------------------------------------------DASHBORD ETULISATEURE

$sql = "SELECT * FROM utilisateurs";
$stmt = $pdo->query($sql);
$utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);

//-----------------------------------------------------------------------------bannire

if (isset($_POST['bannir'])) {
    $id = $_POST['id'];

    $sql = "UPDATE utilisateurs
     SET is_banned = NOT is_banned
     WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    header('Location: admin.php');
    exit;
}
//--------------------------------------------------------------------------------delete 

if (isset($_POST['supprimer'])) {
    $id = $_POST['id'];

    $sql = "DELETE FROM utilisateurs
     WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    header('Location: admin.php');
    exit;
}
//----------------------------------------------------------------------modifier role 

if (isset($_POST['modifier'])) {
    $id = $_POST['id'];
    $role = $_POST['role'];

    $sql = "UPDATE utilisateurs
            SET role_etulisateure = :role
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'role' => $role,
        'id' => $id
    ]);

    header('Location: admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration | SkillSwap</title>
    <link rel="stylesheet" href="../public/css/admin.css">
</head>
<body>

    <div class="admin-layout">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <a href="../public/index.php" class="logo">
                Skill<span>Swap.</span>
            </a>

            <div class="sidebar-label">MENU PRINCIPAL</div>

            <nav class="sidebar-nav">
                <a href="#" class="nav-link active">
                    <span>▦</span> Tableau de bord
                </a>

                <a href="#" class="nav-link">
                    <span>♙</span> Utilisateurs
                </a>

                <a href="#" class="nav-link">
                    <span>▤</span> Ateliers
                </a>

                <a href="#" class="nav-link">
                    <span>✧</span> Compétences
                </a>
            </nav>

            <div class="sidebar-bottom">
                <a href="../auth/logout.php" class="logout-link">
                    ↪ Déconnexion
                </a>
            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content">

            <header class="topbar">
                <div>
                    <p class="topbar-label">ESPACE ADMINISTRATEUR</p>
                    <h1>Gestion des membres</h1>
                </div>

                <div class="admin-profile">
                    <div class="avatar">A</div>
                    <div>
                        <strong>Administrateur</strong>
                        <span> Admin <?php $_SESSION['nom'] ?></span>
                    </div>
                </div>
            </header>

            <!-- WELCOME -->
            <section class="welcome-section">
                <div>
                    <span class="welcome-tag">ADMINISTRATION</span>
                    <h2>Bonjour <?php $_SESSION['nom'] ?></h2>
                    <p>Gérez les membres et contrôlez les accès à SkillSwap.</p>
                </div>
            </section>

            <!-- STATISTICS -->
            <section class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon purple">♙</div>
                    <p>Total des membres</p>
                    <h2><?= $nombre_utilisateurs ?></h2>
                    <p>Nombre total d'utilisateurs</p>
                    <span>Comptes inscrits</span>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">✓</div>
                    <p>Membres actifs</p>
                    <h3><?= $nombre_actifs?></h3>
                    <span>Comptes disponibles</span>
                </div>

                <div class="stat-card">
                    <div class="stat-icon red">⊘</div>
                    <p>Membres bannis</p>
                    <h3><?= $nombre_banni ?></h3>
                    <span>Accès suspendus</span>
                </div>

                <div class="stat-card">
                    <div class="stat-icon yellow">♛</div>
                    <p>Administrateurs</p>
                    <h3><?= $nombre_admins?></h3>
                    <span>Comptes administrateurs</span>
                </div>

            </section>

            <!-- MEMBERS -->
            <section class="members-section">

                <div class="section-heading">
                    <div>
                        <h2>Liste des membres</h2>
                        <p>Consultez et gérez les comptes de la communauté.</p>
                    </div>

                    <button class="add-button" type="button">
                        + Ajouter un membre
                    </button>
                </div>

                <!-- SEARCH AND FILTER -->
                <div class="filters">

                    <div class="search-box">
                        <span>⌕</span>
                        <input type="search" placeholder="Rechercher un membre...">
                    </div>

                    <select>
                        <option value="">Tous les rôles</option>
                        <option value="admin">Administrateur</option>
                        <option value="membre">Membre</option>
                    </select>

                    <select>
                        <option value="">Tous les statuts</option>
                        <option value="actif">Actif</option>
                        <option value="banni">Banni</option>
                    </select>

                </div>

                <!-- TABLE -->
                <div class="table-container">

                    <table>
                        <thead>
                            <tr>
                                <th>MEMBRE</th>
                                <th>EMAIL</th>
                                <th>RÔLE</th>
                                <th>STATUT</th>
                                <th>INSCRIPTION</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>

                    <tbody>

    <?php foreach ($utilisateurs as $utilisateur): ?>
    <?php $estBanni = $utilisateur['is_banned']; ?>
    <?php $estAdmin = $utilisateur['role_etulisateure']; ?>

        <tr>
            <td>
                <div class="member-info">
                    <div class="member-avatar purple">
                        <?=$utilisateur['nom'][0] ?>
                    </div>

                    <strong>
                        <?= $utilisateur['nom'] ?>
                    </strong>
                </div>
            </td>

            <td><?= $utilisateur['email'] ?></td>

            <td>
                <span class="role">
                    <?= $utilisateur['role_etulisateure'] ?>
                </span>
            </td>
            <td>
               <?php if ($utilisateur['is_banned']): ?>
                    <span class="status banned-status">Banni</span>
                <?php elseif ($utilisateur['is_active']): ?>
                    <span class="status active-status">Actif</span>
                <?php else: ?>
                    <span class="status inactive-status">Inactif</span>
                <?php endif; ?>
            </td>

            <td>
                <?= $utilisateur['date_inscription'] ?>
            </td>

            <td>
                <div class="actions">

<form method="POST" action="admin.php">

    <input type="hidden" name="id" value="<?= $utilisateur['id'] ?>">
    <select name="role">
        <option value="membre">Membre</option>
        <option value="admin">Administrateur</option>
    </select>
    <button type="submit" name="modifier">Modifier</button>

</form>

<form method="POST" action="admin.php">

        <input type="hidden" name="id" value="<?= $utilisateur['id'] ?>">
        <button type="submit" name="bannir"  class="action-btn 
        <?= $estBanni ? 'activate-btn' : 'ban-btn' ?>">
        <?= $estBanni ? 'Débannir' : 'Bannir' ?>
        </button>

</form>

<form method="POST" action="admin.php">

        <input type="hidden" name="id" value="<?= $utilisateur['id'] ?>">
        <button type="submit" name="supprimer" class="action-btn delete-btn">Supprimer
        </button>

</form>
                </div>
            </td>
        </tr>

    <?php endforeach; ?>

</tbody>
                    </table>

                </div>

                <div class="table-footer">
                    <p>Affichage de 4 membres sur 125</p>

                    <div class="pagination">
                        <button type="button">Précédent</button>
                        <button type="button" class="current-page">1</button>
                        <button type="button">2</button>
                        <button type="button">3</button>
                        <button type="button">Suivant</button>
                    </div>
                </div>

            </section>

            <footer class="admin-footer">
                © 2026 SkillSwap. Tous droits réservés.
            </footer>

        </main>

    </div>

</body>
</html>
