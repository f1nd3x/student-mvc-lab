<?php require __DIR__ . '/../../../include/header.php'; ?>
<?php if ($user): ?>
    <article class="user-card">
        <h1 class="page__title">Карточка студента</h1>
        <dl class="user-card__details">
            <div class="user-card__row">
                <dt class="user-card__label">ID</dt>
                <dd class="user-card__value"><?= (int) $user['id'] ?></dd>
            </div>
            <div class="user-card__row">
                <dt class="user-card__label">Имя</dt>
                <dd class="user-card__value"><?= e($user['name']) ?></dd>
            </div>
            <div class="user-card__row">
                <dt class="user-card__label">Email</dt>
                <dd class="user-card__value"><?= e($user['email']) ?></dd>
            </div>
        </dl>
    </article>
<?php else: ?>
    <div class="alert alert--warning">
        <h1 class="page__title">Студент не найден</h1>
        <p>Проверьте ссылку или вернитесь к списку.</p>
    </div>
<?php endif; ?>
<p><a class="button button--secondary" href="index.php">Назад к списку</a></p>
<?php require __DIR__ . '/../../../include/footer.php'; ?>