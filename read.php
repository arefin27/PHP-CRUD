<?php include 'header.php'; ?>
<?php include 'db.php'; ?>

<div class="card">
    <h2>User List</h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th> 
                    <th>Name</th> 
                    <th>Email</th> 
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $sql = "SELECT * FROM users";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
            ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['name']; ?></td>
                    <td><?= $row['email']; ?></td>
                    <td class="actions">
                        <a href="update.php?id=<?= $row['id']; ?>" class="btn-sm btn-edit">Edit</a>
                        <a href="delete.php?id=<?= $row['id']; ?>" class="btn-sm btn-delete">Delete</a>
                    </td>
                </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='4' class='center text-muted'>No users found</td></tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
