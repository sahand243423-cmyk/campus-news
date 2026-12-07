<?php
require_once __DIR__ . '/db.php';
function categories(PDO $pdo): array { return $pdo->query('SELECT id,name FROM categories ORDER BY name')->fetchAll(); }
function articleQuery(): string { return 'SELECT a.*, c.name AS category, u.name AS author FROM articles a JOIN categories c ON a.category_id=c.id LEFT JOIN users u ON a.author_id=u.id'; }
function articles(PDO $pdo, string $search='', int $category=0): array {
    $sql=articleQuery().' WHERE 1=1'; $params=[];
    if ($search !== '') { $sql.=' AND (a.title LIKE ? OR a.summary LIKE ? OR a.body LIKE ?)'; $term='%'.$search.'%'; $params=[$term,$term,$term]; }
    if ($category>0) { $sql.=' AND a.category_id=?'; $params[]=$category; }
    $stmt=$pdo->prepare($sql.' ORDER BY a.published_at DESC,a.id DESC'); $stmt->execute($params); return $stmt->fetchAll();
}
function oneArticle(PDO $pdo, int $id): ?array { $stmt=$pdo->prepare(articleQuery().' WHERE a.id=?'); $stmt->execute([$id]); return $stmt->fetch() ?: null; }
