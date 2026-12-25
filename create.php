<?php
require_once 'fields.php';

// POST送信以外は登録画面へ戻す
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// フォームデータの取得
$title    = trim($_POST['title'] ?? '');
$url      = trim($_POST['url'] ?? '');
$category = $_POST['category'] ?? '';
$rating   = $_POST['rating'] ?? '';
$status   = $_POST['status'] ?? '';
$memo     = trim($_POST['memo'] ?? '');
$tag      = trim($_POST['tag'] ?? '');

// 必須項目のチェック
if ($title === '' || $url === '' || $category === '') {
    exit('必須項目が入力されていません。<a href="index.php">戻る</a>');
}

// DB接続とデータ登録
$pdo = db_conn();

$sql = 'INSERT INTO bookmarks (title, url, category, rating, status, memo, tag)
        VALUES (:title, :url, :category, :rating, :status, :memo, :tag)';

$stmt = $pdo->prepare($sql);
$stmt->bindValue(':title', $title, PDO::PARAM_STR);
$stmt->bindValue(':url', $url, PDO::PARAM_STR);
$stmt->bindValue(':category', $category, PDO::PARAM_STR);
$stmt->bindValue(':rating', $rating, PDO::PARAM_STR);
$stmt->bindValue(':status', $status, PDO::PARAM_STR);
$stmt->bindValue(':memo', $memo, PDO::PARAM_STR);
$stmt->bindValue(':tag', $tag, PDO::PARAM_STR);

$stmt->execute();

// 登録完了後、一覧画面へリダイレクト
header('Location: read.php');
exit;
