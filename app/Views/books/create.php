<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Livro - Biblioteca MVC</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>
    <div class="container">
        <div class="dashboard-container">
            <div class="dashboard-header">
                <h1>📚 Adicionar Novo Livro</h1>
                <div class="user-info">
                    <a href="<?= BASE_URL ?>/index.php?action=books" class="btn btn-secondary btn-sm">Voltar</a>
                </div>
            </div>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <?= htmlspecialchars($_SESSION['error']) ?>
                    <?php unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>/index.php?action=storeBook">
                <div class="form-group">
                    <label for="title">Título *</label>
                    <input type="text" id="title" name="title" required placeholder="Digite o título do livro">
                </div>

                <div class="form-group">
                    <label for="author">Autor *</label>
                    <input type="text" id="author" name="author" required placeholder="Digite o nome do autor">
                </div>

                <div class="form-group">
                    <label for="isbn">ISBN</label>
                    <input type="text" id="isbn" name="isbn" placeholder="Ex: 978-3-16-148410-0">
                </div>

                <div class="form-group">
                    <label for="year_published">Ano de Publicação</label>
                    <input type="number" id="year_published" name="year_published" min="1000" max="<?= date('Y') ?>" placeholder="Ex: 2023">
                </div>

                <div class="form-group">
                    <label for="genre">Gênero</label>
                    <input type="text" id="genre" name="genre" placeholder="Ex: Ficção, Romance, Biografia">
                </div>

                <div class="form-group">
                    <label for="status">Status *</label>
                    <select id="status" name="status" required>
                        <option value="quero_ler" selected>Quero Ler</option>
                        <option value="lendo">Lendo</option>
                        <option value="lido">Lido</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="description">Descrição</label>
                    <textarea id="description" name="description" placeholder="Adicione uma descrição ou resumo do livro"></textarea>
                </div>

                <button type="submit" class="btn btn-success">Adicionar Livro</button>
            </form>
        </div>
    </div>
</body>
</html>
