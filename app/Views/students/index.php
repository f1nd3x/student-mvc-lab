<?php require __DIR__ . '/../../../include/header.php'; ?>
<section class="user-list">
    <h1 class="page__title">Список студентов</h1>
    <p class="page__lead">Сведения загружаются из базы данных.</p>
    <?php if (!$users): ?>
        <p class="user-list__empty">В базе данных пока нет записей.</p>
    <?php else: ?>
        <ul class="user-list__items">
        <?php foreach ($users as $user): ?>
            <li class="user-list__item">
                <a class="user-list__link" href="index.php?action=show&amp;id=<?= (int) $user['id'] ?>">
                    <?= e($user['name']) ?>
                </a>
                <span class="user-list__email"><?= e($user['email']) ?></span>
            </li>
        <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../../../include/footer.php'; ?>