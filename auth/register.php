<?php
session_start();

require_once __DIR__ . '/../config/database.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'] ;
    $confirmation = $_POST['confirmation'] ;

    if (empty($nom) || empty($email) || empty($mot_de_passe) || empty($confirmation)) {
        $erreur = "Veuillez remplir tous les champs.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "Veuillez saisir une adresse email valide.";

    } elseif (strlen($mot_de_passe) < 8) {
        $erreur = "Le mot de passe doit contenir au moins 8 caractères.";

    } elseif ($mot_de_passe !== $confirmation) {
        $erreur = "Les mots de passe ne correspondent pas.";

    } else {
        try {
            $sql = "SELECT id FROM utilisateurs WHERE email = :email";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['email' => $email]);

            if ($stmt->fetch()) {
                $erreur = "Cette adresse email est déjà utilisée.";

            } else {
                $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

                $sql = "INSERT INTO utilisateurs (nom, email, mot_de_passe)
                        VALUES (:nom, :email, :mot_de_passe)";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    'nom' => $nom,
                    'email' => $email,
                    'mot_de_passe' => $mot_de_passe_hash
                ]);

                $_SESSION['succes_flash'] = "Votre compte a été créé. Vous pouvez maintenant vous connecter.";

                header('Location: login.php');
                exit;
            }

        } catch (PDOException $e) {
    $erreur = $e->getMessage();
}
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | SkillSwap</title>
    <link rel="stylesheet" href="../public/css/home.css">
</head>

<body class="auth-page">

    <section class="auth-left">
        <a href="../public/index.php" class="auth-brand">
            Skill<span>Swap.</span>
        </a>

        <div class="auth-presentation">
            <span class="auth-tag">REJOIGNEZ LA COMMUNAUTÉ</span>

            <h1>Le partage commence avec vous.</h1>

            <p>
                Créez votre compte, découvrez de nouvelles compétences
                et partagez votre expertise avec les autres membres.
            </p>

            <div class="auth-quote">
                <span>«</span>
                Chaque personne a quelque chose à transmettre.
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
                <span class="form-label">NOUVEAU MEMBRE</span>
                <h2>Créez votre compte.</h2>
                <p>Quelques informations pour rejoindre SkillSwap.</p>
            </div>

            <?php if (!empty($erreur)): ?>
                <div class="form-message error-message">
                    <?= $erreur ?>
                </div>
            <?php endif; ?>

            <form action="register.php" method="POST" class="auth-form">

                <div class="form-group">
                    <label for="nom">Nom complet</label>
                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        placeholder="Votre nom complet"
                        value=""
                        autocomplete="name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Adresse email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="exemple@email.com"
                        value=""
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe</label>
                    <input
                        type="password"
                        id="mot_de_passe"
                        name="mot_de_passe"
                        placeholder="Minimum 8 caractères"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="confirmation">Confirmer le mot de passe</label>
                    <input
                        type="password"
                        id="confirmation"
                        name="confirmation"
                        placeholder="Confirmez votre mot de passe"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button type="submit" class="submit-button">
                    Créer mon compte
                    <span>→</span>
                </button>

            </form>

            <div class="form-footer">
                <p>Vous avez déjà un compte ?</p>
                <a href="login.php" class="outline-button">
                    Se connecter
                </a>
            </div>

            <a href="../public/index.php" class="back-link">
                ← Retour à l'accueil
            </a>

        </div>

    </section>

</body>
</html>