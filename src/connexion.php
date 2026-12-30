<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/fichier.php';
require_once __DIR__ . '/config/database.php';

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['mot_de_passe'] ?? '');

    if (!verify_csrf_token()) {
        $error = 'Le formulaire a expiré. Veuillez réessayer.';
    } elseif ($email === '' || $password === '') {
        $error = 'Veuillez remplir tous les champs.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Veuillez saisir une adresse e-mail valide.';
    } else {
        // Requête préparée : la saisie ne peut pas modifier la structure SQL.
        $userStatement = $pdo->prepare(
            'SELECT id, nom, email, mot_de_passe FROM member WHERE email = :email LIMIT 1'
        );
        $userStatement->execute(['email' => $email]);
        $user = $userStatement->fetch();

        if ($user && password_verify($password, $user['mot_de_passe'])) {
            session_regenerate_id(true);
            $_SESSION['member_id'] = (int) $user['id'];
            $_SESSION['nom'] = $user['nom'];

            set_flash('success', 'Connexion réussie. Bienvenue ' . $user['nom'] . ' !');

            header('Location: profil.php');
            exit;
        }

        // Message volontairement générique : ne révèle pas si l'e-mail existe.
        $error = 'Adresse e-mail ou mot de passe incorrect.';
    }
}

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion — Workshop</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
<header class="site-header">
  <a class="brand" href="index.php"><span class="brand-mark">S</span><span>Workshop</span></a>
  <a class="text-link" href="inscrit.php">← Retour au catalogue</a>
</header>
<main class="auth-layout">
  <section class="auth-aside">
    <span class="eyebrow">BON RETOUR</span>
    <h1>Reprenez là où votre curiosité vous a mené.</h1>
    <p>Connectez-vous pour retrouver vos cours et continuer votre progression.</p>
    <div class="auth-quote">Un petit pas chaque jour fait une grande différence.</div>
  </section>
  <section class="auth-card">
    <span class="eyebrow">ESPACE MEMBRE</span>
    <h2>Connexion</h2>
    <p class="muted">Entrez vos identifiants pour accéder à votre espace.</p>

    <?php if ($flash): ?>
      <div class="notice notice-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
      <div class="notice notice-error"><?= h($error) ?></div>
    <?php endif; ?>

    <form action="connexion.php" method="POST" class="form-stack">
      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
      <label class="form-label" for="email">Adresse e-mail</label>
      <input class="form-control" id="email" name="email" type="email" placeholder="vous@exemple.com" autocomplete="email" value="<?= h($email) ?>" required>

      <label class="form-label" for="mot_de_passe">Mot de passe</label>
      <input class="form-control" id="mot_de_passe" name="mot_de_passe" type="password" placeholder="Votre mot de passe" autocomplete="current-password" required>

      <button class="button button-primary button-full" type="submit">Se connecter <span>→</span></button>
    </form>
    <p class="auth-switch">Pas encore de compte ? <a href="inscrit.php">Créer un compte</a></p>
  </section>
</main>
</body>
</html>