<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Livros - Biblioteca MVC</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>
    <div class="container">
        <div class="dashboard-container">
            <div class="dashboard-header">
                <h1>📚 Meus Livros</h1>
                <div class="user-info">
                    <a href="<?= BASE_URL ?>/index.php?action=dashboard" class="btn btn-secondary btn-sm">Voltar ao Dashboard</a>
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

            <div class="actions">
                <a href="<?= BASE_URL ?>/index.php?action=createBook" class="btn btn-success">+ Adicionar Novo Livro</a>
            </div>

            <?php if (empty($books)): ?>
                <div class="empty-state">
                    <h3>Nenhum livro cadastrado ainda</h3>
                    <p>Comece adicionando seu primeiro livro à biblioteca!</p>
                </div>
            <?php else: ?>
                <div class="books-grid">
                    <?php foreach ($books as $book): ?>
                        <div class="book-card">
                            <h3><?= htmlspecialchars($book['title']) ?></h3>
                            <p><strong>Autor:</strong> <?= htmlspecialchars($book['author']) ?></p>
                            
                            <?php if (!empty($book['isbn'])): ?>
                                <p><strong>ISBN:</strong> <?= htmlspecialchars($book['isbn']) ?></p>
                            <?php endif; ?>
                            
                            <?php if (!empty($book['year_published'])): ?>
                                <p><strong>Ano:</strong> <?= htmlspecialchars($book['year_published']) ?></p>
                            <?php endif; ?>
                            
                            <?php if (!empty($book['genre'])): ?>
                                <p><strong>Gênero:</strong> <?= htmlspecialchars($book['genre']) ?></p>
                            <?php endif; ?>
                            
                            <?php if (!empty($book['description'])): ?>
                                <p><strong>Descrição:</strong> <?= htmlspecialchars(substr($book['description'], 0, 100)) ?><?= strlen($book['description']) > 100 ? '...' : '' ?></p>
                            <?php endif; ?>
                            
                            <span class="book-status status-<?= $book['status'] ?>">
                                <?php
                                    $statusLabels = [
                                        'lido' => 'Lido',
                                        'lendo' => 'Lendo',
                                        'quero_ler' => 'Quero Ler'
                                    ];
                                    echo $statusLabels[$book['status']];
                                ?>
                            </span>

                            <div class="book-actions">
                                <a href="<?= BASE_URL ?>/index.php?action=editBook&id=<?= $book['id'] ?>" class="btn btn-primary btn-sm">Editar</a>
                                <form method="POST" action="<?= BASE_URL ?>/index.php?action=deleteBook" style="display: inline;">
                                    <input type="hidden" name="id" value="<?= $book['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja remover este livro?')">Remover</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
