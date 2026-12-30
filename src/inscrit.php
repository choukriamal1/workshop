<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/fichier.php';

$errors = [];
$nom = '';
$email = '';
$prenom = '';
$formationId = 0;
$formations = $pdo->query('SELECT id, nom FROM formation ORDER BY nom')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim((string) ($_POST['nom'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $prenom = trim((string) ($_POST['prenom'] ?? ''));
    $formationId = (int) ($_POST['formation_id'] ?? 0);
    $password = (string) ($_POST['mot_de_passe'] ?? '');

    if (!verify_csrf_token()) {
        $errors[] = 'Le formulaire a expiré. Veuillez réessayer.';
    }

    if ($nom === '') {
        $errors[] = 'Le nom est obligatoire.';
    } elseif (text_length($nom) > 50) {
        $errors[] = 'Le nom ne doit pas dépasser 50 caractères.';
    }

    if ($prenom === '') {
        $errors[] = 'Le prénom est obligatoire.';
    } elseif (text_length($prenom) > 80) {
        $errors[] = 'Le prénom ne doit pas dépasser 80 caractères.';
    }

    if (!in_array($formationId, array_map('intval', array_column($formations, 'id')), true)) {
        $errors[] = 'Veuillez choisir une formation.';
    }

    if ($email === '') {
        $errors[] = 'L’adresse e-mail est obligatoire.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Veuillez saisir une adresse e-mail valide.';
    } elseif (text_length($email) > 60) {
        $errors[] = 'L’adresse e-mail est trop longue.';
    }

    if ($password === '') {
        $errors[] = 'Le mot de passe est obligatoire.';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }

    if (!$errors) {
        $duplicateStatement = $pdo->prepare(
            'SELECT id, nom, email FROM member WHERE email = :email LIMIT 1'
        );
        $duplicateStatement->execute([
            'email' => $email,
        ]);
        $duplicate = $duplicateStatement->fetch();

        if ($duplicate) {
            if (strcasecmp($duplicate['email'], $email) === 0) {
                $errors[] = 'Cette adresse e-mail est déjà utilisée.';
             }// else {
            //     $errors[] = 'Ce nom est déjà utilisé. Choisissez un autre nom.';
            // }
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            try {
                $insertUser = $pdo->prepare(
                    "INSERT INTO member (nom, prenom, email, mot_de_passe, formation_id)
                     VALUES (:nom, :prenom, :email, :mot_de_passe, :formation_id)"
                );
                $insertUser->execute([
                    'nom' => $nom,
                    'email' => $email,
                    'mot_de_passe' => $passwordHash,
                    'prenom' => $prenom,
                    'formation_id' => $formationId,
                ]);

                session_regenerate_id(true);
                $_SESSION['member_id'] = (int) $pdo->lastInsertId();
                $_SESSION['nom'] = $nom;
            

                set_flash('success', 'Votre compte a été créé. Bienvenue !');
                header('Location: profil.php');
                exit;
            } catch (PDOException $exception) {
                if ($exception->getCode() === '23000') {
                    $errors[] = 'Cette adresse e-mail ou ce nom est déjà utilisé.';
                } else {
                    throw $exception;
                }
            }
        }
    }
}

$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Créer un compte </title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
<header class="site-header">
  <a class="brand" href="inscrit.php"><span class="brand-mark">W</span><span>WORKSHOP</span></a>
</header>
<main class="auth-layout">
  <section class="auth-aside">
    <span class="eyebrow">VOTRE PROCHAINE ÉTAPE</span>
    <h1>Chaque compétence ouvre une nouvelle porte.</h1>
    <p>Créez votre compte et commencez à construire votre parcours d'apprentissage.</p>
    <div class="auth-quote">« Le meilleur investissement est celui que vous faites en vous-même. »</div>
  </section>
  <section class="auth-card">
    <span class="eyebrow">REJOIGNEZ LE WORKSHOP</span>
    <h2>Créer votre compte</h2>
    <p class="muted">Quelques informations suffisent pour commencer.</p>

    <?php if ($flash): ?>
      <div class="notice notice-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
    <?php endif; ?>
    <?php if ($errors): ?>
      <div class="notice notice-error">
        <ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul>
      </div>
    <?php endif; ?>

    <form action="inscrit.php" method="POST" class="form-stack">
      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
      <label class="form-label" for="nom">Nom complet</label>
      <input class="form-control" id="nom" name="nom" type="text" maxlength="50" placeholder="Ex. Yassine Borak" autocomplete="name" value="<?= h($nom) ?>" required>

      <label class="form-label" for="prenom">Prénom</label>
      <input class="form-control" id="prenom" name="prenom" type="text" maxlength="80" autocomplete="given-name" value="<?= h($prenom) ?>" required>

      <label class="form-label" for="formation_id">Formation</label>
      <select class="form-control" id="formation_id" name="formation_id" required>
        <option value="">Choisir une formation</option>
        <?php foreach ($formations as $formation): ?>
          <option value="<?= h($formation['id']) ?>" <?= (int) $formation['id'] === $formationId ? 'selected' : '' ?>><?= h($formation['nom']) ?></option>
        <?php endforeach; ?>
      </select>

      <label class="form-label" for="email">Adresse e-mail</label>
      <input class="form-control" id="email" name="email" type="email" maxlength="60" placeholder="vous@exemple.com" autocomplete="email" value="<?= h($email) ?>" required>

      <label class="form-label" for="mot_de_passe">Mot de passe</label>
      <input class="form-control" id="mot_de_passe" name="mot_de_passe" type="password" placeholder="Au moins 8 caractères" autocomplete="new-password" minlength="8" required>

      <button class="button button-primary button-full" type="submit">Créer mon compte <span>→</span></button>
    </form>
    <p class="auth-switch">Vous avez déjà un compte ? <a href="connexion.php">Se connecter</a></p>
  </section>
</main>
</body>
</html>