<?php
session_start();
include "conn.php";

$userId = 1; // Fake user for testing — later use $_SESSION['user']['id']

// HANDLE CREATE
if (isset($_POST['createPost'])) {
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    mysqli_query($conn, "INSERT INTO posts (user_id, content) VALUES ($userId, '$content')");
    header("Location: crud.php");
}

// HANDLE DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM posts WHERE id=$id");
    header("Location: crud.php");
}

// HANDLE UPDATE
if (isset($_POST['updatePost'])) {
    $id = $_POST['postId'];
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    mysqli_query($conn, "UPDATE posts SET content='$content' WHERE id=$id");
    header("Location: crud.php");
}

// FETCH ALL POSTS
$posts = mysqli_query($conn, "SELECT * FROM posts ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>CRUD – Facebook Style</title>
    <style>
        body { font-family: Arial; background: #f0f2f5; }
        .container { width: 50%; margin: 30px auto; }
        .card { background: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        textarea { width: 100%; height: 80px; border-radius: 6px; padding: 10px; }
        button { padding: 10px 15px; border: none; background: #1877f2; color: white; border-radius: 6px; cursor: pointer; }
        .btn-delete { background: red; }
        .btn-edit { background: orange; }
    </style>
</head>

<body>

<div class="container">

    <div class="card">
        <h2>Create Post</h2>
        <form method="POST">
            <textarea name="content" placeholder="What's on your mind?" required></textarea>
            <br><br>
            <button name="createPost">Post</button>
        </form>
    </div>

    <h2>Your Posts</h2>

    <?php while ($row = mysqli_fetch_assoc($posts)): ?>
        <div class="card">
            <p><?= $row['content'] ?></p>
            <small>Posted on: <?= $row['created_at'] ?></small>
            <br><br>

            <!-- DELETE BUTTON -->
            <a href="crud.php?delete=<?= $row['id'] ?>">
                <button class="btn-delete">Delete</button>
            </a>
            <a href="add_friend.php?delete=<?= $row['id'] ?>">
                <button class="btn-delete">add</button>
            </a>

            <!-- EDIT BUTTON triggers popup -->
            <button onclick="openEdit(<?= $row['id'] ?>, `<?= $row['content'] ?>`)" class="btn-edit">Edit</button>
        </div>
    <?php endwhile; ?>

</div>

<!-- UPDATE POPUP FORM -->
<div id="editModal" 
     style="display:none; position:fixed; left:0; top:0; width:100%; height:100%;
            background:rgba(0,0,0,0.5); justify-content:center; align-items:center;">
    
    <div class="card" style="width:40%;">
        <h2>Edit Post</h2>
        <form method="POST">
            <input type="hidden" name="postId" id="editId">
            <textarea name="content" id="editContent"></textarea>
            <br><br>
            <button name="updatePost">Update Post</button>
            <button type="button" onclick="closeEdit()" style="background:gray;">Cancel</button>
        </form>
    </div>
</div>

<script>
function openEdit(id, content) {
    document.getElementById('editModal').style.display = 'flex';
    document.getElementById('editId').value = id;
    document.getElementById('editContent').value = content;
}
function closeEdit() {
    document.getElementById('editModal').style.display = 'none';
}
</script>

</body>
</html>
