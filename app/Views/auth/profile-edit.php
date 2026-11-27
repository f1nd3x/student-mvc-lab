<?php require __DIR__ . '/../../../include/header.php'; ?>

<style>
.profile-edit-card {
    max-width: 480px;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 28px 32px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
}
.profile-edit-card .page__title {
    margin: 0 0 22px;
    font-size: 22px;
    font-weight: 600;
    color: #111827;
}
.profile-edit-form {
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.profile-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
.profile-field label {
    font-size: 13px;
    font-weight: 500;
    color: #374151;
}
.profile-field input,
.profile-field textarea {
    width: 100%;
    padding: 9px 12px;
    font: inherit;
    font-size: 14px;
    color: #111827;
    background: #f9fafb;
    border: 1px solid #d1d5db;
    border-radius: 7px;
    box-sizing: border-box;
    transition: border-color 0.15s, background 0.15s;
}
.profile-field input:focus,
.profile-field textarea:focus {
    outline: none;
    background: #ffffff;
    border-color: #111827;
}
.profile-field textarea {
    resize: vertical;
    min-height: 90px;
}
.profile-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 8px;
}
.btn-primary {
    padding: 9px 18px;
    font: inherit;
    font-size: 14px;
    font-weight: 500;
    color: #ffffff;
    background: #111827;
    border: 1px solid #111827;
    border-radius: 7px;
    cursor: pointer;
}
.btn-primary:hover {
    background: #1f2937;
}
.btn-ghost {
    padding: 9px 16px;
    font-size: 14px;
    font-weight: 500;
    color: #4b5563;
    background: transparent;
    border: 1px solid #d1d5db;
    border-radius: 7px;
    text-decoration: none;
}
.btn-ghost:hover {
    background: #f3f4f6;
    color: #111827;
}
</style>

<section class="profile-edit-card">
    <h1 class="page__title">Редактирование профиля</h1>

    <?php if (!empty($errors)): ?>
        <div class="alert alert--error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form class="profile-edit-form" action="index.php?action=profile-edit" method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

        <div class="profile-field">
            <label for="name">Имя *</label>
            <input type="text" id="name" name="name" maxlength="100" required value="<?= e($name) ?>">
        </div>

        <div class="profile-field">
            <label for="phone">Телефон</label>
            <input type="text" id="phone" name="phone" maxlength="30" placeholder="+7 (999) 000-00-00" value="<?= e($phone) ?>">
        </div>

        <div class="profile-field">
            <label for="city">Город</label>
            <input type="text" id="city" name="city" maxlength="100" value="<?= e($city) ?>">
        </div>

        <div class="profile-field">
            <label for="birth_date">Дата рождения</label>
            <input type="date" id="birth_date" name="birth_date" max="<?= date('Y-m-d') ?>" value="<?= e($birthDate) ?>">
        </div>

        <div class="profile-field">
            <label for="about_me">Информация о себе</label>
            <textarea id="about_me" name="about_me" maxlength="1000"><?= e($aboutMe) ?></textarea>
        </div>

        <div class="profile-actions">
            <button class="btn-primary" type="submit">Сохранить</button>
            <a class="btn-ghost" href="index.php?action=profile">Отмена</a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../../../include/footer.php'; ?>