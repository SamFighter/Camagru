<?php if (!empty($errors)): ?>
    <ul>
        <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>


<form method="post" action="/register">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" maxlength="20" minlength="3" required>

    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" maxlength="255" required>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" minlength="8" required>

    <button type="submit">Submit</button>
</form>