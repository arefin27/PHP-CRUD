<?php

session_start();
include 'header.php';

// connect to DB
$db_available = false;
if (file_exists(__DIR__ . '/db.php')) {
    include_once 'db.php'; 
    if (isset($conn) && $conn instanceof mysqli) $db_available = true;
}


$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 
    $content = trim($_POST['content'] ?? '');
    if ($content !== '' && $db_available) {
        $ins = $conn->prepare("INSERT INTO posts (content, created_at) VALUES (?, NOW())");
        if ($ins) {
            $ins->bind_param('s', $content);
            $ok = $ins->execute();
            if ($ok) {
                $ins->close();
                // redirect to avoid form resubmit
                header('Location: index.php');
                exit;
            } else {
                $flash = 'Error inserting post: ' . htmlspecialchars($ins->error);
                $ins->close();
            }
        } else {
            $flash = 'Prepare failed: ' . htmlspecialchars($conn->error);
        }
    } else {
        if (!$db_available) $flash = 'Database not available.';
        else $flash = 'Post content cannot be empty.';
    }
}

// --- Load posts from DB
$feed = [];
if ($db_available) {
    $sql = "SELECT p.id, p.content, p.image, p.created_at, u.name AS author
            FROM posts p
            LEFT JOIN users u ON p.user_id = u.id
            ORDER BY p.id DESC
            LIMIT 100";
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->execute();
        $res = $stmt->get_result();
        while ($r = $res->fetch_assoc()) {
            $feed[] = [
                'id' => (int)$r['id'],
                'author' => $r['author'] ? $r['author'] : 'Anonymous',
                'time' => $r['created_at'],
                'content' => $r['content'],
                'image' => $r['image']
            ];
        }
        $stmt->close();
    } else {
        
    }
}

// fallback placeholders if feed empty
if (count($feed) === 0) {
    for ($i = 1; $i <= 6; $i++) {
        $feed[] = [
            'id' => $i,
            'author' => "User {$i}",
            'time' => date('Y-m-d H:i', strtotime("-{$i} hours")),
            'content' => "This is a sample placeholder post #{$i}. Replace with real posts table content.",
            'image' => ($i % 2 === 0) ? "https://picsum.photos/800/400?random={$i}" : null
        ];
    }
}
?>

<link rel="stylesheet" href="style-feed.css">

<div class="feed-layout">

  <!-- LEFT SIDEBAR -->
  <aside class="sidebar left">
    <div class="profile-card card">
      <div class="avatar">A</div>
      <div>
        <div class="strong">Admin</div>
        <div class="text-muted">Manage your app</div>
      </div>
    </div>

    <nav class="card nav-list">
      <a href="index.php" class="nav-item">📰 Feed</a>
      <a href="create.php" class="nav-item">➕ Create User</a>
      <a href="read.php" class="nav-item">👥 Users</a>
      <a href="edit_file.php?file=style.css" class="nav-item">⚙ Customize</a>
    </nav>

    <div class="card suggestions">
      <h4>Shortcuts</h4>
      <ul>
        <li><a href="read.php">View Users</a></li>
        <li><a href="create.php">Add New</a></li>
      </ul>
    </div>
  </aside>

  <!-- MAIN FEED -->
  <main class="main">
    <!-- flash -->
    <?php if ($flash): ?>
      <div class="card">
        <div class="alert alert-error"><?php echo $flash; ?></div>
      </div>
    <?php endif; ?>

    <!-- composer (posts to same file) -->
    <div class="composer card">
      <div style="display:flex; gap:12px; align-items:flex-start;">
        <div class="avatar small">U</div>
        <form method="post" action="" style="flex:1;">
          <textarea name="content" placeholder="What's happening?" rows="3" style="width:100%; padding:10px; border-radius:8px; border:1px solid #e6e9ef;"></textarea>
          <div class="composer-actions" style="margin-top:8px; display:flex; justify-content:space-between; align-items:center;">
            <div class="text-muted">You are posting as <strong>Admin</strong></div>
            <div>
              <button class="btn btn-ghost" type="button">🌄 Photo</button>
              <button class="btn btn-primary" type="submit">Post</button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- feed list -->
    <div class="feed-list">
      <?php foreach ($feed as $post): ?>
        <article class="post card" id="post-<?php echo (int)$post['id']; ?>">
          <header class="post-head">
            <div style="display:flex; gap:12px; align-items:center;">
              <div class="avatar"><?php echo strtoupper(substr($post['author'],0,1)); ?></div>
              <div>
                <div class="strong"><?php echo htmlspecialchars($post['author']); ?></div>
                <div class="text-muted" style="font-size:13px;"><?php echo htmlspecialchars($post['time']); ?></div>
              </div>
            </div>
            <div class="post-actions">
              <a class="btn-sm btn-ghost" href="view_source.php?file=read.php">•••</a>
            </div>
          </header>

          <div class="post-body">
            <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>

            <?php if (!empty($post['image'])): ?>
              <div class="post-image" style="margin-top:10px;">
                <img src="<?php echo htmlspecialchars($post['image']); ?>" alt="post image" style="width:100%; border-radius:8px;">
              </div>
            <?php endif; ?>
          </div>

          <footer class="post-foot">
            <div class="actions-row">
              <button class="btn btn-ghost btn-sm">Like</button>
              <button class="btn btn-ghost btn-sm">Comment</button>
              <button class="btn btn-ghost btn-sm">Share</button>
            </div>
            <div class="right text-muted">0 likes • 0 comments</div>
          </footer>
        </article>
      <?php endforeach; ?>
    </div>

    <!-- load more -->
    <div style="text-align:center; margin:18px 0;">
      <a href="#" class="btn btn-secondary">Load more</a>
    </div>
  </main>

  <!-- RIGHT SIDEBAR -->
  <aside class="sidebar right">
    <div class="card">
      <h4>People you may know</h4>
      <ul class="profile-list">
        <?php for ($i=1;$i<=5;$i++): ?>
          <li>
            <div style="display:flex; gap:10px; align-items:center;">
              <div class="avatar small"><?php echo chr(64+$i+1); ?></div>
              <div>
                <div class="strong">Person <?php echo $i; ?></div>
                <div class="text-muted" style="font-size:13px;">Mutual friends</div>
              </div>
            </div>
            <div>
              <button class="btn btn-primary btn-sm">Add</button>
            </div>
          </li>
        <?php endfor; ?>
      </ul>
    </div>

    <div class="card">
      <h4>Trending</h4>
      <ol class="trending">
        <li>#php</li>
        <li>#webdev</li>
        <li>#crud</li>
      </ol>
    </div>
  </aside>
</div>

<?php include 'footer.php'; ?>
