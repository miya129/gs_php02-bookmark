<?php
require_once 'fields.php';

$pdo = db_conn();
$sql = 'SELECT * FROM bookmarks ORDER BY created_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute();
$bookmarks = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ブックマーク一覧</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 32px 16px 64px;
            background-color: #f0f2f1;
            font-family: "Helvetica Neue", Arial, "Hiragino Kaku Gothic ProN", "Hiragino Sans", Meiryo, sans-serif;
            color: #222;
        }
        .container {
            max-width: 760px;
            margin: 0 auto;
        }
        h1 {
            font-size: 28px;
            margin: 0 0 12px;
            color: #1c1c1c;
        }
        .nav-link {
            display: inline-block;
            margin-bottom: 24px;
            color: #1a56db;
            text-decoration: underline;
            font-size: 15px;
        }
        .empty-card {
            background-color: #fff;
            border-radius: 12px;
            padding: 32px;
            text-align: center;
            color: #666;
        }
        .card-list {
            display: grid;
            gap: 16px;
        }
        .bookmark-card {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 22px 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }
        .card-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
            font-size: 12px;
        }
        .badge {
            padding: 4px 10px;
            border-radius: 999px;
            font-weight: 600;
        }
        .badge-cat {
            background-color: #e6f0ec;
            color: #174c3c;
        }
        .badge-status {
            background-color: #edf2f7;
            color: #4a5568;
        }
        .badge-rate {
            background-color: #fef9e7;
            color: #b7791f;
        }
        .card-title {
            font-size: 19px;
            font-weight: bold;
            margin: 0 0 6px;
        }
        .card-title a {
            color: #174c3c;
            text-decoration: none;
        }
        .card-title a:hover {
            text-decoration: underline;
        }
        .card-url {
            font-size: 13px;
            color: #666;
            word-break: break-all;
            margin: 0 0 12px;
        }
        .card-memo {
            background-color: #f8faf9;
            border-left: 3px solid #174c3c;
            padding: 10px 14px;
            font-size: 14px;
            line-height: 1.6;
            margin: 0 0 12px;
            white-space: pre-wrap;
        }
        .card-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 12px;
            color: #777;
        }
        .tag-text {
            color: #174c3c;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>ブックマーク一覧</h1>
        <a href="index.php" class="nav-link">← 新しくブックマークを作る</a>

        <?php if (empty($bookmarks)): ?>
            <div class="empty-card">
                まだブックマークが登録されていません。
            </div>
        <?php else: ?>
            <div class="card-list">
                <?php foreach ($bookmarks as $item): ?>
                    <div class="bookmark-card">
                        <div class="card-meta">
                            <span class="badge badge-cat"><?= h($item['category']) ?></span>
                            <span class="badge badge-status"><?= h($item['status']) ?></span>
                            <span class="badge badge-rate"><?= h($item['rating']) ?></span>
                        </div>

                        <h2 class="card-title">
                            <a href="<?= h($item['url']) ?>" target="_blank" rel="noopener noreferrer">
                                <?= h($item['title']) ?>
                            </a>
                        </h2>

                        <p class="card-url"><?= h($item['url']) ?></p>

                        <?php if ($item['memo'] !== ''): ?>
                            <div class="card-memo"><?= h($item['memo']) ?></div>
                        <?php endif; ?>

                        <div class="card-footer">
                            <span class="tag-text">
                                <?= $item['tag'] !== '' ? '#' . h($item['tag']) : '' ?>
                            </span>
                            <span>登録日：<?= h($item['created_at']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
