<?php require_once __DIR__ . '/../layout/header.php'; ?>

<div class="container">
    <h1>Modifier un projet</h1>

    <form method="POST" action="index.php?route=update_project&id=<?= $project['id'] ?>">
        <input type="text" name="title" value="<?= htmlspecialchars($project['title']) ?>" required>
        <textarea name="description" required><?= htmlspecialchars($project['description']) ?></textarea>
        <input type="text" name="github" value="<?= htmlspecialchars($project['github']) ?>">
        <input type="text" name="video" value="<?= htmlspecialchars($project['video']) ?>">
        <button type="submit">Modifier</button>
    </form>
</div>

<?php require_once __DIR__ . '/../layout/footer.php'; ?>