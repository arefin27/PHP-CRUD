<?php include 'header.php'; ?>
<?php include 'db.php'; ?>

<div class="card">
    <h2>Create New User</h2>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST["name"];
        $email = $_POST["email"];

        $sql = "INSERT INTO users (name, email) VALUES ('$name', '$email')";
        
        if ($conn->query($sql) === TRUE) {
            echo "<div class='alert alert-success'>User created successfully!</div>";
        } else {
            echo "<div class='alert alert-error'>Error: " . $conn->error . "</div>";
        }
    }
    ?>

    <form method="POST">
        <div class="form-row">
            <label>Name</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-row">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">Create</button>
            <a href="read.php" class="btn btn-ghost">Cancel</a>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
