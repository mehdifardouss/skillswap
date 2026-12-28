<?php
session_start();

require_once __DIR__ . '/../config/database.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];

    if (empty($email) || empty($mot_de_passe)) {
        $erreur = "Veuillez remplir tous les champs.";
    } else {
        try {
            $sql = "SELECT * FROM utilisateurs WHERE email = :email";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['email' => $email]);

            $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($utilisateur && password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {


                $_SESSION['id'] = $utilisateur['id'];
                $_SESSION['nom'] = $utilisateur['nom'];
                $_SESSION['email'] = $utilisateur['email'];
                $_SESSION['role'] = $utilisateur['role_etulisateure'];

            if ($_SESSION['role'] == 'admin'){
                header('Location: ../public/admin.php');
                    exit;
            }
            else{
               header('Location: ../public/index.php');
                    exit;  
            }
             

            } 

        } catch (PDOException $e) {
            $erreur = "Une erreur est survenue. Veuillez réessayer.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | SkillSwap</title>
    <link rel="stylesheet" href="../public/css/home.css">
</head>

<body class="auth-page">

    <section class="auth-left">
        <a href="../public/index.php" class="auth-brand">
            Skill<span>Swap.</span>
        </a>

        <div class="auth-presentation">
            <span class="auth-tag">LA COMMUNAUTÉ DU PARTAGE</span>

            <h1>Vos compétences ont de la valeur.</h1>

            <p>
                Rejoignez une communauté où chacun peut apprendre,
                partager son savoir et transmettre ses compétences.
            </p>

            <div class="auth-quote">
                <span>«</span>
                Apprendre ensemble, progresser ensemble.
            </div>
        </div>

        <div class="auth-left-footer">
            SKILLSWAP — LE SAVOIR SE PARTAGE.
        </div>
    </section>

    <section class="auth-right">

        <div class="auth-form-container">

            <a href="../public/index.php" class="mobile-brand">
                Skill<span>Swap.</span>
            </a>

            <div class="form-heading">
                <span class="form-label">ESPACE MEMBRE</span>
                <h2>Bon retour parmi nous.</h2>
                <p>Connectez-vous pour continuer votre parcours.</p>
            </div>

                <?php if (!empty($erreur)): ?>
                    <div class="form-message error-message">
                        <?= $erreur ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['succes_flash'])): ?>
                    <div class="form-message success-message">
                        <?= $_SESSION['succes_flash'] ?>
                    </div>
                <?php endif; ?>

            <form action="login.php" method="POST" class="auth-form">

                <div class="form-group">
                    <label for="email">Adresse email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="exemple@email.com"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="form-group">
                    <div class="label-row">
                        <label for="mot_de_passe">Mot de passe</label>
                    </div>

                    <input
                        type="password"
                        id="mot_de_passe"
                        name="mot_de_passe"
                        placeholder="Entrez votre mot de passe"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="submit-button">
                    Se connecter
                    <span>→</span>
                </button>

            </form>

            <div class="form-footer">
                <p>Vous n'avez pas encore de compte ?</p>
                <a href="register.php" class="outline-button">
                    Créer un compte
                </a>
            </div>

            <a href="../public/index.php" class="back-link">
                ← Retour à l'accueil
            </a>

        </div>

    </section>

</body>
</html>