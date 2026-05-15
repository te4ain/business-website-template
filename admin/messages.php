<?php
/**
 * Admin — Contact Messages
 *
 * Simple admin page that lists all contact form submissions.
 * No authentication required (demo purposes only).
 */

require_once __DIR__ . '/../includes/db.php';

$messages = [];
$error = null;

try {
    $db = getDB();
    $stmt = $db->query('SELECT * FROM contacts ORDER BY created_at DESC');
    $messages = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = APP_DEBUG ? $e->getMessage() : 'Could not load messages.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — Messages | Ember & Oak</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #0f0f0f;
            color: #f5f0eb;
            line-height: 1.6;
            padding: 40px 24px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 40px;
            flex-wrap: wrap;
            gap: 16px;
        }

        h1 {
            font-size: 1.6rem;
            font-weight: 700;
        }

        .badge {
            background: rgba(232, 133, 59, 0.15);
            color: #e8853b;
            padding: 6px 14px;
            border-radius: 100px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .back-link {
            color: #a8a29e;
            font-size: 0.9rem;
            text-decoration: none;
            transition: color 0.3s;
        }

        .back-link:hover { color: #e8853b; }

        .error-box {
            background: rgba(248, 113, 113, 0.1);
            border: 1px solid rgba(248, 113, 113, 0.2);
            color: #f87171;
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 24px;
        }

        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: #6b6560;
        }

        .empty-state p { font-size: 1.1rem; }

        .table-wrapper {
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid #2a2a2a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        thead {
            background: #1a1a1a;
        }

        th {
            text-align: left;
            padding: 14px 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #a8a29e;
            border-bottom: 1px solid #2a2a2a;
        }

        td {
            padding: 16px 20px;
            font-size: 0.9rem;
            border-bottom: 1px solid #1f1f1f;
            vertical-align: top;
        }

        tr:last-child td { border-bottom: none; }

        tr:hover td {
            background: #161616;
        }

        .msg-preview {
            max-width: 300px;
            color: #a8a29e;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .timestamp {
            color: #6b6560;
            font-size: 0.82rem;
            white-space: nowrap;
        }

        .id-cell {
            color: #6b6560;
            font-size: 0.82rem;
        }

        @media (max-width: 600px) {
            body { padding: 20px 12px; }
            h1 { font-size: 1.3rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>Contact Messages</h1>
            </div>
            <div style="display: flex; align-items: center; gap: 16px;">
                <span class="badge"><?= count($messages) ?> message<?= count($messages) !== 1 ? 's' : '' ?></span>
                <a href="../index.php" class="back-link">&larr; Back to site</a>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="error-box"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (empty($messages) && !$error): ?>
            <div class="empty-state">
                <p>No messages yet. Submissions will appear here.</p>
            </div>
        <?php else: ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Message</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $msg): ?>
                        <tr>
                            <td class="id-cell">#<?= htmlspecialchars($msg['id']) ?></td>
                            <td><?= htmlspecialchars($msg['name']) ?></td>
                            <td><?= htmlspecialchars($msg['email']) ?></td>
                            <td><?= htmlspecialchars($msg['phone'] ?? '—') ?></td>
                            <td class="msg-preview" title="<?= htmlspecialchars($msg['message']) ?>">
                                <?= htmlspecialchars($msg['message']) ?>
                            </td>
                            <td class="timestamp"><?= htmlspecialchars($msg['created_at']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
