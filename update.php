<?php include 'header.php'; ?>
<?php include 'db.php'; ?>

<div class="card">
    <h2>Edit User</h2>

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
        echo "<div class='alert alert-error'>User not found!</div>";
        include 'footer.php';
        exit;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST["name"];
        $email = $_POST["email"];

        $sql = "UPDATE users SET name='$name', email='$email' WHERE id=$id";

        if ($conn->query($sql) === TRUE) {
            echo "<div class='alert alert-success'>User updated successfully!</div>";
        } else {
            echo "<div class='alert alert-error'>Error updating: " . $conn->error . "</div>";
        }
    }
    ?>

    <form method="POST">
        <div class="form-row">
            <label>Name</label>
            <input type="text" name="name" value="<?= $row['name']; ?>" required>
        </div>

        <div class="form-row">
            <label>Email</label>
            <input type="email" name="email" value="<?= $row['email']; ?>" required>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary">Update</button>
            <a href="read.php" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
