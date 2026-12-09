<?php

function blogCommentsRequireSlug($value){
  $slug = strtolower(trim((string)$value));
  if(!preg_match('/^[a-z0-9][a-z0-9._-]{0,190}$/', $slug)){
    fail('invalid_article', 'This blog article could not be identified.', 422);
  }
  return $slug;
}

function blogCommentsRequirePost(){
  if(($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'){
    header('Allow: POST');
    fail('method_not_allowed', 'Use POST to submit this request.', 405);
  }
  $contentType = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0]));
  if($contentType !== 'application/json'){
    fail('unsupported_content_type', 'Submit this request as JSON.', 415);
  }
  newsletterApiRequirePost();
}

function blogCommentsRequireAdmin(){
  blogCommentsRequirePost();
  requireCsrf();
  return requireRole('admin');
}

function blogCommentsId($value){
  if(!is_scalar($value) || !preg_match('/^[1-9][0-9]{0,18}$/', (string)$value)){
    fail('invalid_comment', 'That comment could not be found.', 404);
  }
  return (int)$value;
}

function blogCommentsCharacterLength($value){
  if(function_exists('mb_strlen')) return mb_strlen($value, 'UTF-8');
  if(preg_match_all('/./us', $value, $matches) !== false) return count($matches[0]);
  return strlen($value);
}

function blogCommentsText($value, $field, $required, $maximum){
  if(!is_string($value)) $value = '';
  $text = trim($value);
  if($required && $text === ''){
    fail('missing_' . $field, $field === 'name' ? 'Please enter your name.' : 'Please enter your comment.', 422);
  }
  if(preg_match('//u', $text) !== 1 || blogCommentsCharacterLength($text) > $maximum
    || preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', $text)){
    fail('invalid_' . $field, 'Please keep your ' . $field . ' within the allowed length and remove unsupported characters.', 422);
  }
  return $text;
}

function blogCommentsDispatch($path){
  if($path === 'comments/admin-session'){
    $session = currentSession(false);
    ok([
      'isAdmin'=>($session['role'] ?? '') === 'admin',
      'csrf'=>($session['role'] ?? '') === 'admin' ? $session['csrf'] : null,
      'serverTime'=>nowMs()
    ]);
  }

  if($path === 'comments/list'){
    $slug = blogCommentsRequireSlug($_GET['slug'] ?? '');
    $query = db()->prepare("SELECT id, visitor_name, comment_text, created_at, COALESCE(published_at, created_at) AS published_at
      FROM blog_comments
      WHERE article_slug=? AND parent_id IS NULL AND status='approved'
      ORDER BY created_at ASC");
    $query->execute([$slug]);
    $comments = $query->fetchAll();
    $ids = array_map('intval', array_column($comments, 'id'));
    $repliesByParent = [];
    if($ids){
      $in = implode(',', array_fill(0, count($ids), '?'));
      $replies = db()->prepare("SELECT id, parent_id, visitor_name, comment_text, created_at, COALESCE(published_at, created_at) AS published_at
        FROM blog_comments
        WHERE article_slug=? AND parent_id IN ($in) AND status='approved'
        ORDER BY created_at ASC");
      $replies->execute(array_merge([$slug], $ids));
      foreach($replies->fetchAll() as $reply){
        $reply['is_admin'] = true;
        $repliesByParent[(int)$reply['parent_id']][] = $reply;
      }
    }
    foreach($comments as &$comment){
      $comment['is_admin'] = false;
      $comment['replies'] = $repliesByParent[(int)$comment['id']] ?? [];
    }
    unset($comment);
    $countQuery = db()->prepare("SELECT COUNT(*) FROM blog_comments c
      LEFT JOIN blog_comments p ON c.parent_id=p.id
      WHERE c.article_slug=? AND c.status='approved'
        AND (c.parent_id IS NULL OR (p.status='approved' AND p.parent_id IS NULL))");
    $countQuery->execute([$slug]);
    ok(['comments'=>$comments, 'count'=>(int)$countQuery->fetchColumn()]);
  }

  if($path === 'comments/submit'){
    blogCommentsRequirePost();
    $payload = body();
    if(!is_array($payload)) fail('invalid_request', 'Unable to process this request.', 400);
    if(!is_string($payload['website'] ?? '') || trim($payload['website']) !== ''){
      fail('invalid_request', 'Unable to process this request.', 400);
    }
    $startedAt = filter_var($payload['form_started_at'] ?? null, FILTER_VALIDATE_INT);
    if($startedAt === false || $startedAt > nowMs() || nowMs() - $startedAt < 2000){
      fail('invalid_request', 'Please take a moment to review your comment and try again.', 400);
    }
    $slug = blogCommentsRequireSlug($payload['article_slug'] ?? '');
    $name = blogCommentsText($payload['name'] ?? '', 'name', true, 100);
    $comment = blogCommentsText($payload['comment'] ?? '', 'comment', true, 5000);
    $emailInput = $payload['email'] ?? '';
    if(!is_string($emailInput)){
      fail('invalid_email', 'Please enter a valid email address.', 422);
    }
    $email = strtolower(trim($emailInput));
    if($email !== '' && (strlen($email) > 254 || !validEmail($email))){
      fail('invalid_email', 'Please enter a valid email address.', 422);
    }
    if(preg_match_all('#https?://#i', $comment) > 3){
      fail('spam_detected', 'Please remove excessive links from your comment.', 422);
    }
    try{
      if(!rateLimit('blog-comment:' . hash('sha256', clientIp()), 5, 900)){
        fail('rate_limited', 'Too many comments have been submitted from this connection. Please try again later.', 429);
      }
      db()->prepare("INSERT INTO blog_comments
        (article_slug, visitor_name, visitor_email, comment_text, created_at, status, parent_id, admin_id)
        VALUES (?, ?, ?, ?, ?, 'pending', NULL, NULL)")
        ->execute([$slug, $name, $email !== '' ? $email : null, $comment, nowMs()]);
    }catch(PDOException $e){
      error_log('Blog comment submission failed: ' . $e->getMessage());
      fail('comments_unavailable', 'Unable to submit your comment right now. Please try again later.', 503);
    }
    ok(['message'=>'Thank you for your comment! It will be published after admin approval.']);
  }

  if($path === 'admin/blog-comments/list'){
    requireRole('admin');
    $status = (string)($_GET['status'] ?? 'all');
    if(!in_array($status, ['all', 'pending', 'approved', 'rejected'], true)){
      fail('invalid_status', 'Choose a valid comment status.', 422);
    }
    $article = trim((string)($_GET['article'] ?? ''));
    if($article !== '') $article = blogCommentsRequireSlug($article);
    $limit = min(200, max(1, (int)($_GET['limit'] ?? 50)));
    $offset = min(1000000, max(0, (int)($_GET['offset'] ?? 0)));
    $where = ['parent_id IS NULL'];
    $params = [];
    if($status !== 'all'){ $where[] = 'status=?'; $params[] = $status; }
    if($article !== ''){ $where[] = 'article_slug=?'; $params[] = $article; }
    $whereSql = implode(' AND ', $where);
    $countQuery = db()->prepare("SELECT COUNT(*) FROM blog_comments WHERE $whereSql");
    $countQuery->execute($params);
    $total = (int)$countQuery->fetchColumn();
    $query = db()->prepare("SELECT id, article_slug, visitor_name, visitor_email, comment_text, created_at, status
      FROM blog_comments WHERE $whereSql ORDER BY created_at DESC LIMIT $limit OFFSET $offset");
    $query->execute($params);
    $comments = $query->fetchAll();
    $ids = array_map('intval', array_column($comments, 'id'));
    $repliesByParent = [];
    if($ids){
      $in = implode(',', array_fill(0, count($ids), '?'));
      $replies = db()->prepare("SELECT id, parent_id, visitor_name, comment_text, created_at, updated_at, admin_id
        FROM blog_comments WHERE parent_id IN ($in) ORDER BY created_at ASC");
      $replies->execute($ids);
      foreach($replies->fetchAll() as $reply){
        $repliesByParent[(int)$reply['parent_id']][] = $reply;
      }
    }
    foreach($comments as &$comment){
      $comment['replies'] = $repliesByParent[(int)$comment['id']] ?? [];
    }
    unset($comment);
    $countRows = db()->query("SELECT status, COUNT(*) AS total FROM blog_comments WHERE parent_id IS NULL GROUP BY status")->fetchAll();
    $counts = ['pending'=>0, 'approved'=>0, 'rejected'=>0];
    foreach($countRows as $row){
      if(isset($counts[$row['status']])) $counts[$row['status']] = (int)$row['total'];
    }
    $articles = db()->query("SELECT DISTINCT article_slug FROM blog_comments WHERE parent_id IS NULL ORDER BY article_slug")->fetchAll(PDO::FETCH_COLUMN);
    ok([
      'comments'=>$comments,
      'articles'=>$articles,
      'counts'=>$counts,
      'pendingCount'=>$counts['pending'],
      'total'=>$total,
      'limit'=>$limit,
      'offset'=>$offset
    ]);
  }

  if($path === 'admin/blog-comments/status'){
    $admin = blogCommentsRequireAdmin();
    $id = blogCommentsId(inp('id'));
    $status = (string)inp('status', '');
    if(!in_array($status, ['approved', 'rejected'], true)){
      fail('invalid_status', 'Choose Approve or Reject.', 422);
    }
    $now = nowMs();
    $update = db()->prepare("UPDATE blog_comments SET status=?, published_at=CASE WHEN ?='approved' THEN COALESCE(published_at, ?) ELSE NULL END
      WHERE id=? AND parent_id IS NULL");
    $update->execute([$status, $status, $now, $id]);
    if(!$update->rowCount()){
      $check = db()->prepare("SELECT id FROM blog_comments WHERE id=? AND parent_id IS NULL");
      $check->execute([$id]);
      if(!$check->fetch()) fail('not_found', 'That visitor comment could not be found.', 404);
    }
    audit('blog_comment_' . $status, (string)$id, ['by'=>$admin['uid']]);
    ok(['status'=>$status]);
  }

  if($path === 'admin/blog-comments/reply'){
    $admin = blogCommentsRequireAdmin();
    $parentId = blogCommentsId(inp('id'));
    $reply = blogCommentsText(inp('reply', ''), 'comment', true, 5000);
    $parentQuery = db()->prepare("SELECT id, article_slug FROM blog_comments WHERE id=? AND parent_id IS NULL");
    $parentQuery->execute([$parentId]);
    $parent = $parentQuery->fetch();
    if(!$parent) fail('not_found', 'That visitor comment could not be found.', 404);
    db()->prepare("INSERT INTO blog_comments
      (article_slug, visitor_name, visitor_email, comment_text, created_at, published_at, status, parent_id, admin_id)
      VALUES (?, 'FineDots', NULL, ?, ?, ?, 'approved', ?, ?)")
      ->execute([$parent['article_slug'], $reply, $now, $now, $parentId, $admin['uid']]);
    audit('blog_comment_reply', (string)$parentId, ['by'=>$admin['uid']]);
    ok(['message'=>'Reply published successfully.']);
  }

  if($path === 'admin/blog-comments/reply/update'){
    $admin = blogCommentsRequireAdmin();
    $id = blogCommentsId(inp('id'));
    $reply = blogCommentsText(inp('reply', ''), 'comment', true, 5000);
    $update = db()->prepare("UPDATE blog_comments SET comment_text=?, updated_at=? WHERE id=? AND parent_id IS NOT NULL");
    $update->execute([$reply, nowMs(), $id]);
    if(!$update->rowCount()){
      $check = db()->prepare("SELECT id FROM blog_comments WHERE id=? AND parent_id IS NOT NULL");
      $check->execute([$id]);
      if(!$check->fetch()) fail('not_found', 'That administrator reply could not be found.', 404);
    }
    audit('blog_comment_reply_updated', (string)$id, ['by'=>$admin['uid']]);
    ok([]);
  }

  if($path === 'admin/blog-comments/reply/delete'){
    $admin = blogCommentsRequireAdmin();
    $id = blogCommentsId(inp('id'));
    $delete = db()->prepare("DELETE FROM blog_comments WHERE id=? AND parent_id IS NOT NULL");
    $delete->execute([$id]);
    if(!$delete->rowCount()) fail('not_found', 'That administrator reply could not be found.', 404);
    audit('blog_comment_reply_deleted', (string)$id, ['by'=>$admin['uid']]);
    ok([]);
  }

  if($path === 'admin/blog-comments/delete'){
    $admin = blogCommentsRequireAdmin();
    $id = blogCommentsId(inp('id'));
    $pdo = db();
    try{
      $pdo->beginTransaction();
      $pdo->prepare("DELETE FROM blog_comments WHERE parent_id=?")->execute([$id]);
      $delete = $pdo->prepare("DELETE FROM blog_comments WHERE id=? AND parent_id IS NULL");
      $delete->execute([$id]);
      if(!$delete->rowCount()){
        $pdo->rollBack();
        fail('not_found', 'That visitor comment could not be found.', 404);
      }
      $pdo->commit();
    }catch(PDOException $e){
      if($pdo->inTransaction()) $pdo->rollBack();
      error_log('Blog comment deletion failed: ' . $e->getMessage());
      fail('comments_unavailable', 'Unable to delete that comment right now.', 503);
    }
    audit('blog_comment_deleted', (string)$id, ['by'=>$admin['uid']]);
    ok([]);
  }

  fail('not_found', 'Unknown blog comment endpoint.', 404);
}
