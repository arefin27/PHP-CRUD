<?php include 'header.php'; ?>
<?php include 'db.php'; ?>

<div class="card">
    <h2>Delete User</h2>

    <?php
    if (!isset($_GET['id'])) {
        echo "<div class='alert alert-error'>Invalid request.</div>";
        include 'footer.php';
        exit;
    }

    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM users WHERE id=$id");
    $row = $result->fetch_assoc();

    if (!$row) {
        echo "<div class='alert alert-error'>User not found.</div>";
        include 'footer.php';
        exit;
    }

    if (isset($_POST['confirm_delete'])) {
        $sql = "DELETE FROM users WHERE id=$id";

        if ($conn->query($sql) === TRUE) {
            echo "<div class='alert alert-success'>User deleted successfully!</div>";
        } else {
            echo "<div class='alert alert-error'>Error deleting record: " . $conn->error . "</div>";
        }
    }
    ?>

    <p>Are you sure you want to delete the user <strong><?= $row['name']; ?></strong>?</p>

    <form method="POST">
        <button class="btn btn-delete" name="confirm_delete">Yes, Delete</button>
        <a href="read.php" class="btn btn-ghost">Cancel</a>
    </form>
</div>

<?php include 'footer.php'; ?>
