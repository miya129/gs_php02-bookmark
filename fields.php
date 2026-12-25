<?php
// プルダウンの選択肢定義
$categories = [
    '学習・技術',
    'ニュース・記事',
    '動画・エンタメ',
    'グルメ・お店',
    'ショッピング',
    'その他'
];

$ratings = [
    '★★★★★ 最高',
    '★★★★☆ おすすめ',
    '★★★☆☆ 普通',
    '★★☆☆☆ メモ用'
];

$statuses = [
    'あとで見る',
    'チェック済み',
    '何度も見返す'
];

// XSS対策用エスケープ関数
function h($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

// データベース接続関数（XAMPPの初期設定）
function db_conn() {
    $db_name = 'gs_bookmark_db';
    $db_host = 'localhost';
    $db_user = 'root';
    $db_pass = ''; // XAMPP初期設定はパスワードなし

    try {
        $dsn = "mysql:dbname={$db_name};charset=utf8mb4;host={$db_host}";
        $pdo = new PDO($dsn, $db_user, $db_pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        exit('DB接続エラー: ' . h($e->getMessage()));
    }
}
