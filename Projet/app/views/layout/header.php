<?php
// header.php
$pageTitle = $pageTitle ?? 'Papeterie — Inscription';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <style>
        :root {
            --bg-page: #f7f5f0;
            --bg-card: #ffffff;
            --text-main: #1f2937;
            --text-muted: #6b7280;
            --primary: #1d4ed8;
            --primary-hover: #1e40af;
            --accent: #d97706;
            --border: #e5e7eb;
            --error: #dc2626;
            --success: #15803d;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--bg-page);
            color: var(--text-main);
            line-height: 1.5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            padding: 1rem 1.5rem;
        }

        .nav-container {
            max-width: 1040px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }

        .brand {
            font-weight: 700;
            font-size: 1.15rem;
            color: var(--primary);
            text-decoration: none;
        }

        .nav-links a {
            margin-left: 1rem;
            text-decoration: none;
            color: var(--text-main);
            font-size: 0.95rem;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .auth-card {
            width: 100%;
            max-width: 540px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-top: 4px solid var(--accent);
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .auth-card h1 {
            margin: 0 0 0.4rem;
            font-size: 1.5rem;
        }

        .subtitle {
            margin: 0 0 1.5rem;
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.35rem;
        }

        input {
            width: 100%;
            padding: 0.65rem 0.75rem;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 0.95rem;
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.15);
        }

        input.is-invalid {
            border-color: var(--error);
        }

        .error-msg {
            display: block;
            min-height: 1.1rem;
            color: var(--error);
            font-size: 0.82rem;
            margin-top: 0.25rem;
        }

        .hint {
            display: block;
            color: var(--text-muted);
            font-size: 0.8rem;
            margin-top: 0.25rem;
        }

        .btn-submit {
            width: 100%;
            margin-top: 0.5rem;
            padding: 0.75rem 1rem;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-submit:hover {
            background: var(--primary-hover);
        }

        .alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: var(--success);
            padding: 0.75rem 1rem;
            border-radius: 6px;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        footer {
            background: var(--bg-card);
            border-top: 1px solid var(--border);
            padding: 1rem 1.5rem;
            text-align: center;
            color: var(--text-muted);
            font-size: 0.85rem;
        }
    </style>
</head>

<body>
    <header>
        <div class="nav-container">
            <a class="brand" href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>">📒 Papeterie</a>
            <nav class="nav-links">
                <a href="<?= htmlspecialchars(BASE_URL, ENT_QUOTES, 'UTF-8') ?>">Catalogue</a>
                <a href="<?= htmlspecialchars(BASE_URL . 'Authentification/connexion.php', ENT_QUOTES, 'UTF-8') ?>">Connexion</a>
            </nav>
        </div>
    </header>
    <main>