<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ブログ管理システム</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1, h2 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .btn {
            display: inline-block;
            padding: 8px 12px;
            margin: 5px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }
        .btn-edit {
            background-color: #4CAF50;
        }
        .btn-delete {
            background-color: #f44336;
        }
        .btn-new {
            background-color: #008CBA;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], textarea, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        textarea {
            height: 200px;
        }
        .tag-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .tag-item {
            background-color: #e0e0e0;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 14px;
        }
        .checkbox-group {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 5px;
        }
        .checkbox-group label {
            display: flex;
            align-items: center;
            font-weight: normal;
            margin-bottom: 0;
        }
        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
        }
        .success {
            background-color: #dff0d8;
            color: #3c763d;
            border: 1px solid #d6e9c6;
        }
        .error {
            background-color: #f2dede;
            color: #a94442;
            border: 1px solid #ebccd1;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>ブログ管理システム</h1>
        
        <?php
        // データベース接続
        $host = 'localhost:8889';
        $dbname = 'blog';
        $username = 'root';
        $password = 'root';
        
        try {
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            die("データベース接続に失敗しました: " . $e->getMessage());
        }
        
        // 機能のルーティング
        $action = isset($_GET['action']) ? $_GET['action'] : 'list';
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        // メッセージ表示
        if (isset($_GET['message'])) {
            $message_type = isset($_GET['message_type']) ? $_GET['message_type'] : 'success';
            echo '<div class="message ' . $message_type . '">' . htmlspecialchars($_GET['message']) . '</div>';
        }
        
        // 記事一覧表示
        if ($action == 'list') {
            // 記事データの取得
            $stmt = $pdo->query("
                SELECT p.*, GROUP_CONCAT(t.name) as tag_names 
                FROM posts p 
                LEFT JOIN post_tag pt ON p.id = pt.post_id 
                LEFT JOIN tags t ON pt.tag_id = t.id 
                GROUP BY p.id 
                ORDER BY p.created_at DESC
            ");
            $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            
            <h2>記事一覧</h2>
            <a href="?action=new" class="btn btn-new">新規投稿</a>
            
            <?php if (count($posts) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>タイトル</th>
                        <th>本文</th>
                        <th>タグ</th>
                        <th>作成日時</th>
                        <th>操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $post): ?>
                    <tr>
                        <td><?php echo isset($post['title']) ? htmlspecialchars($post['title']) : 'タイトルなし'; ?></td>
                        <td>
                            <?php 
                            $content = isset($post['content']) ? $post['content'] : '';
                            echo nl2br(htmlspecialchars(substr($content, 0, 100) . (strlen($content) > 100 ? '...' : ''))); 
                            ?>
                        </td>
                        <td>
                            <div class="tag-container">
                                <?php if (!empty($post['tag_names'])): 
                                    $tags = explode(',', $post['tag_names']);
                                    foreach ($tags as $tag): ?>
                                        <span class="tag-item"><?php echo htmlspecialchars($tag); ?></span>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span>タグなし</span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td><?php echo isset($post['created_at']) ? htmlspecialchars($post['created_at']) : '日時不明'; ?></td>
                        <td>
                            <a href="?action=edit&id=<?php echo $post['id']; ?>" class="btn btn-edit">編集</a>
                            <a href="?action=delete&id=<?php echo $post['id']; ?>" class="btn btn-delete" onclick="return confirm('本当に削除しますか？')">削除</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
                <p>投稿された記事はありません。</p>
            <?php endif; ?>
            
            <?php
        }
        
        // 新規投稿・編集フォーム
        elseif ($action == 'new' || $action == 'edit') {
            $title = '';
            $content = '';
            $selected_tags = [];
            
            // 編集モードの場合、既存データを取得
            if ($action == 'edit' && $id > 0) {
                $stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
                $stmt->execute([$id]);
                $post = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($post) {
                    $title = isset($post['title']) ? $post['title'] : '';
                    $content = isset($post['content']) ? $post['content'] : '';
                    
                    // 選択されたタグを取得
                    $stmt = $pdo->prepare("SELECT tag_id FROM post_tag WHERE post_id = ?");
                    $stmt->execute([$id]);
                    $selected_tags = $stmt->fetchAll(PDO::FETCH_COLUMN);
                } else {
                    header("Location: ?message=記事が見つかりません&message_type=error");
                    exit;
                }
            }
            
            // すべてのタグを取得
            $stmt = $pdo->query("SELECT * FROM tags");
            $tags = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            
            <h2><?php echo $action == 'new' ? '新規投稿' : '記事編集'; ?></h2>
            
            <form action="?action=save" method="post">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                
                <div class="form-group">
                    <label for="title">タイトル</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($title); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="content">本文</label>
                    <textarea id="content" name="content" required><?php echo htmlspecialchars($content); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>タグ（複数選択可）</label>
                    <div class="checkbox-group">
                        <?php foreach ($tags as $tag): ?>
                        <label>
                            <input type="checkbox" name="tags[]" value="<?php echo isset($tag['id']) ? $tag['id'] : ''; ?>" 
                                <?php echo in_array($tag['id'], $selected_tags) ? 'checked' : ''; ?>>
                            <?php echo isset($tag['name']) ? htmlspecialchars($tag['name']) : ''; ?>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-new">保存</button>
                    <a href="?" class="btn">キャンセル</a>
                </div>
            </form>
            
            <?php
        }
        
        // 保存処理
        elseif ($action == 'save') {
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $title = trim($_POST['title']);
            $content = trim($_POST['content']);
            $tags = isset($_POST['tags']) ? $_POST['tags'] : [];
            
            // バリデーション
            if (empty($title) || empty($content)) {
                header("Location: ?message=タイトルと本文は必須です&message_type=error");
                exit;
            }
            
            try {
                if ($id > 0) {
                    // 更新
                    $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
                    $stmt->execute([$title, $content, $id]);
                    $message = "記事を更新しました";
                } else {
                    // 新規作成
                    $stmt = $pdo->prepare("INSERT INTO posts (title, content, created_at) VALUES (?, ?, NOW())");
                    $stmt->execute([$title, $content]);
                    $id = $pdo->lastInsertId();
                    $message = "記事を作成しました";
                }
                
                // タグの関連付けを更新
                // 既存の関連付けを削除
                $stmt = $pdo->prepare("DELETE FROM post_tag WHERE post_id = ?");
                $stmt->execute([$id]);
                
                // 新しい関連付けを追加
                if (!empty($tags)) {
                    $stmt = $pdo->prepare("INSERT INTO post_tag (post_id, tag_id, created_at) VALUES (?, ?, NOW())");
                    foreach ($tags as $tag_id) {
                        $stmt->execute([$id, (int)$tag_id]);
                    }
                }
                
                header("Location: ?message=" . urlencode($message));
                exit;
                
            } catch(PDOException $e) {
                header("Location: ?message=エラーが発生しました: " . urlencode($e->getMessage()) . "&message_type=error");
                exit;
            }
        }
        
        // 削除処理
        elseif ($action == 'delete' && $id > 0) {
            try {
                // タグの関連付けを削除
                $stmt = $pdo->prepare("DELETE FROM post_tag WHERE post_id = ?");
                $stmt->execute([$id]);
                
                // 記事を削除
                $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
                $stmt->execute([$id]);
                
                header("Location: ?message=記事を削除しました");
                exit;
                
            } catch(PDOException $e) {
                header("Location: ?message=削除中にエラーが発生しました: " . urlencode($e->getMessage()) . "&message_type=error");
                exit;
            }
        }
        ?>
    </div>
</body>
</html>