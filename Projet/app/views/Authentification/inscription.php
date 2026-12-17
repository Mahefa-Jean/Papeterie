<?php
// Authentification/inscription.php
$pageTitle = 'Inscription — Papeterie';
$loadInscriptionJs = true;

$errors = [];
$old = [
    'full_name' => '',
    'email' => '',
    'address' => '',
    'phone' => ''
];
$registered = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['full_name'] = trim($_POST['full_name'] ?? '');
    $old['email'] = trim($_POST['email'] ?? '');
    $old['address'] = trim($_POST['address'] ?? '');
    $old['phone'] = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    if ($old['full_name'] === '') {
        $errors['full_name'] = 'Veuillez saisir votre nom et prénom.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Veuillez saisir une adresse e-mail valide.';
    }
    if ($old['address'] === '') {
        $errors['address'] = 'Veuillez saisir votre adresse.';
    }
    if ($old['phone'] === '') {
        $errors['phone'] = 'Veuillez saisir un numéro de téléphone.';
    }
    if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
        $errors['password'] = 'Au moins 8 caractères avec lettres et chiffres.';
    }
    if ($password !== $passwordConfirm || $passwordConfirm === '') {
        $errors['password_confirm'] = 'La confirmation ne correspond pas au mot de passe.';
    }

    if (empty($errors)) {
        // Ici, vous insérerez l'utilisateur dans SQLite avec :
        // $hash = password_hash($password, PASSWORD_DEFAULT);
        $registered = true;
        $old = ['full_name' => '', 'email' => '', 'address' => '', 'phone' => ''];
    }
}

require_once __DIR__ . '/../layout/header.php';
?>

<section class="auth-card">
    <h1>Créer un compte</h1>
    <p class="subtitle">Accédez à l'espace de gestion et de commande de la papeterie.</p>

    <?php if ($registered): ?>
        <div class="alert-success">
            Inscription validée. Vous pouvez maintenant vous connecter.
        </div>
    <?php endif; ?>

    <form id="inscriptionForm" action="<?= htmlspecialchars(BASE_URL . 'inscription', ENT_QUOTES, 'UTF-8') ?>" method="post" novalidate>
        <div class="form-group">
            <label for="full_name">Nom et prénom</label>
            <input
                type="text"
                id="full_name"
                name="full_name"
                value="<?= htmlspecialchars($old['full_name']) ?>"
                placeholder="Ex. Nadia Rakoto"
                required
            >
            <small class="error-msg" id="err-full_name"><?= htmlspecialchars($errors['full_name'] ?? '') ?></small>
        </div>

        <div class="form-group">
            <label for="email">Adresse e-mail</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= htmlspecialchars($old['email']) ?>"
                placeholder="exemple@domaine.mg"
                required
            >
            <small class="error-msg" id="err-email"><?= htmlspecialchars($errors['email'] ?? '') ?></small>
        </div>

        <div class="form-group">
            <label for="address">Adresse</label>
            <input
                type="text"
                id="address"
                name="address"
                value="<?= htmlspecialchars($old['address']) ?>"
                placeholder="Rue, quartier ou établissement"
                required
            >
            <small class="error-msg" id="err-address"><?= htmlspecialchars($errors['address'] ?? '') ?></small>
        </div>

        <div class="form-group">
            <label for="phone">Téléphone</label>
            <input
                type="tel"
                id="phone"
                name="phone"
                value="<?= htmlspecialchars($old['phone']) ?>"
                placeholder="Ex. +261 32 11 400 10"
                required
            >
            <small class="error-msg" id="err-phone"><?= htmlspecialchars($errors['phone'] ?? '') ?></small>
        </div>

        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input
                type="password"
                id="password"
                name="password"
                autocomplete="new-password"
                required
            >
            <span class="hint">Minimum 8 caractères, incluant des lettres et des chiffres.</span>
            <small class="error-msg" id="err-password"><?= htmlspecialchars($errors['password'] ?? '') ?></small>
        </div>

        <div class="form-group">
            <label for="password_confirm">Confirmation du mot de passe</label>
            <input
                type="password"
                id="password_confirm"
                name="password_confirm"
                autocomplete="new-password"
                required
            >
            <small class="error-msg" id="err-password_confirm"><?= htmlspecialchars($errors['password_confirm'] ?? '') ?></small>
        </div>

        <button type="submit" class="btn-submit">S'inscrire</button>
    </form>
</section>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>