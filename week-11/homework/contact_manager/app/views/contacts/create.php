<h1>Add New Contact</h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" action="index.php?route=/store" class="card-form">
    <div class="form-group">
        <label for="full_name">Full Name *</label>
        <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($old['full_name']) ?>">
    </div>

    <div class="form-group">
        <label for="email">Email Address *</label>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($old['email']) ?>">
    </div>

    <div class="form-group">
        <label for="phone">Phone Number *</label>
        <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($old['phone']) ?>">
    </div>

    <div class="form-group">
        <label for="address">Address</label>
        <input type="text" id="address" name="address" value="<?= htmlspecialchars($old['address']) ?>">
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Save Contact</button>
        <a href="index.php?route=/" class="btn btn-secondary">Cancel</a>
    </div>
</form>