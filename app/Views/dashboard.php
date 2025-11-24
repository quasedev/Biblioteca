<?php
$bookModel = new Book();
$userId = $_SESSION['user']['id'];
$stats = $bookModel->countByStatus($userId);
$totalBooks = array_sum($stats);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Biblioteca MVC</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>
    <div class="container">
        <div class="dashboard-container">
            <div class="dashboard-header">
                <h1>📚 Minha Biblioteca</h1>
                <div class="user-info">
                    <span>Olá, <strong><?= htmlspecialchars($_SESSION['user']['name']) ?></strong>!</span>
                    <a href="<?= BASE_URL ?>/index.php?action=logout" class="btn btn-secondary btn-sm">Sair</a>
                </div>
            </div>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($_SESSION['success']) ?>
                    <?php unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <?= htmlspecialchars($_SESSION['error']) ?>
                    <?php unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total de Livros</h3>
                    <div class="number"><?= $totalBooks ?></div>
                </div>
                <div class="stat-card">
                    <h3>Livros Lidos</h3>
                    <div class="number"><?= $stats['lido'] ?></div>
                </div>
                <div class="stat-card">
                    <h3>Lendo Agora</h3>
                    <div class="number"><?= $stats['lendo'] ?></div>
                </div>
                <div class="stat-card">
                    <h3>Quero Ler</h3>
                    <div class="number"><?= $stats['quero_ler'] ?></div>
                </div>
            </div>

            <div class="actions">
                <a href="<?= BASE_URL ?>/index.php?action=books" class="btn btn-primary">Ver Meus Livros</a>
                <a href="<?= BASE_URL ?>/index.php?action=createBook" class="btn btn-success">Adicionar Novo Livro</a>
            </div>

            <div style="padding: 20px; background: #f8f9fa; border-radius: 10px; text-align: center;">
                <h3 style="color: #333; margin-bottom: 10px;">Bem-vindo à sua Biblioteca Pessoal!</h3>
                <p style="color: #666;">Organize seus livros, acompanhe suas leituras e descubra novos mundos através da leitura. 📖</p>
            </div>
        </div>
    </div>
</body>
</html>
