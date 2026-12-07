<article class="card">
<?php if ($a['image']): ?><img src="<?= e($a['image']) ?>" alt="<?= e($a['title']) ?>"><?php else: ?><div class="placeholder">No photo yet</div><?php endif; ?>
<span class="tag"><?= e($a['category']) ?></span><h3><a href="article.php?id=<?= (int)$a['id'] ?>"><?= e($a['title']) ?></a></h3><p class="meta"><?= e(date('d M Y',strtotime($a['published_at']))) ?> · <?= e($a['author'] ?? 'Editorial team') ?></p><p><?= e($a['summary']) ?></p><a href="article.php?id=<?= (int)$a['id'] ?>">Read full article →</a></article>
