<?php
require_once 'fields.php';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ブックマークを作る</title>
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
            max-width: 640px;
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
        .card {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }
        input[type="text"],
        input[type="url"],
        select,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #cfd4d2;
            border-radius: 6px;
            font-size: 15px;
            background-color: #fff;
            color: #222;
        }
        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #174c3c;
        }
        textarea {
            min-height: 110px;
            resize: vertical;
        }
        .submit-btn {
            width: 100%;
            padding: 14px;
            background-color: #174c3c;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 8px;
            transition: background-color 0.2s;
        }
        .submit-btn:hover {
            background-color: #113a2e;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>ブックマークを作る</h1>
        <a href="read.php" class="nav-link">ブックマーク一覧を見る →</a>

        <div class="card">
            <form action="create.php" method="POST">
                <div class="form-group">
                    <label for="title">サイト名・記事タイトル（必須）</label>
                    <input type="text" id="title" name="title" placeholder="例：PHP公式マニュアル" required>
                </div>

                <div class="form-group">
                    <label for="url">URL（必須）</label>
                    <input type="url" id="url" name="url" placeholder="https://example.com" required>
                </div>

                <div class="form-group">
                    <label for="category">カテゴリ</label>
                    <select id="category" name="category" required>
                        <option value="">カテゴリを選んでください</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= h($cat) ?>"><?= h($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="rating">おすすめ度</label>
                    <select id="rating" name="rating" required>
                        <?php foreach ($ratings as $rate): ?>
                            <option value="<?= h($rate) ?>"><?= h($rate) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="status">ステータス</label>
                    <select id="status" name="status" required>
                        <?php foreach ($statuses as $st): ?>
                            <option value="<?= h($st) ?>"><?= h($st) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="memo">メモ・覚えておきたいポイント（任意）</label>
                    <textarea id="memo" name="memo" placeholder="例：PDOの書き方が分かりやすくまとまっていた"></textarea>
                </div>

                <div class="form-group">
                    <label for="tag">タグ（任意）</label>
                    <input type="text" id="tag" name="tag" placeholder="例：PHP, 課題, 参考資料">
                </div>

                <button type="submit" class="submit-btn">登録する</button>
            </form>
        </div>
    </div>
</body>
</html>
