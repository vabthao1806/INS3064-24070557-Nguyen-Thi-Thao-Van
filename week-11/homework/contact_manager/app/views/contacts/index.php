<h1>Contacts Directory</h1>

<?php if (!empty($flash)): ?>
    <div class="alert alert-success"><?= htmlspecialchars($flash) ?></div>
<?php endif; ?>

<?php if (empty($contacts)): ?>
    <p class="empty-msg">No contacts found. Click <strong>+ Add Contact</strong> to create one.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($contacts as $c): ?>
                <tr>
                    <td><?= (int)$c['id'] ?></td>
                    <td><strong><?= htmlspecialchars($c['full_name']) ?></strong></td>
                    <td><?= htmlspecialchars($c['email']) ?></td>
                    <td><?= htmlspecialchars($c['phone']) ?></td>
                    <td><?= htmlspecialchars($c['address'] ?? '') ?></td>
                    <td class="actions">
                        <a href="index.php?route=/edit&id=<?= (int)$c['id'] ?>" class="btn btn-edit">Edit</a>
                        <a href="index.php?route=/delete&id=<?= (int)$c['id'] ?>"
                           class="btn btn-delete"
                           onclick="return confirm('Delete this contact?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>