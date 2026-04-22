<?php
require 'db.php';

$message = "";

// ADD
if (isset($_POST['add'])) {
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname  = mysqli_real_escape_string($conn, $_POST['lastname']);

    if ($firstname && $lastname) {
        $sql = "INSERT INTO Guests_Tbl (firstname, lastname) VALUES ('$firstname', '$lastname')";
        mysqli_query($conn, $sql);
        $message = "Guest added successfully.";
    } else {
        $message = "All fields are required.";
    }
}

// UPDATE
if (isset($_POST['update'])) {
    $guest_id  = (int) $_POST['guest_id'];
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname  = mysqli_real_escape_string($conn, $_POST['lastname']);

    $sql = "UPDATE Guests_Tbl SET firstname='$firstname', lastname='$lastname' WHERE guest_id=$guest_id";
    mysqli_query($conn, $sql);
    $message = "Guest updated successfully.";
}

// DELETE
if (isset($_GET['delete'])) {
    $guest_id = (int) $_GET['delete'];
    $sql = "DELETE FROM Guests_Tbl WHERE guest_id=$guest_id";
    mysqli_query($conn, $sql);
    $message = "Guest deleted.";
}

// FETCH for edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $guest_id  = (int) $_GET['edit'];
    $result    = mysqli_query($conn, "SELECT * FROM Guests_Tbl WHERE guest_id=$guest_id");
    $edit_data = mysqli_fetch_assoc($result);
}

// FETCH all guests
$guests = mysqli_query($conn, "SELECT * FROM Guests_Tbl ORDER BY guest_id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Guest Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Guest Management</h2>
    <a href="index.php" class="btn btn-back">← Back</a>

    <?php if ($message): ?>
        <div class="alert"><?= $message ?></div>
    <?php endif; ?>

    <!-- FORM -->
    <div class="form-box">
        <h3><?= $edit_data ? "Edit Guest" : "Add Guest" ?></h3>
        <form method="POST">
            <?php if ($edit_data): ?>
                <div class="form-group">
                    <label>Guest ID</label>
                    <input type="text" value="<?= $edit_data['guest_id'] ?>" disabled>
                    <input type="hidden" name="guest_id" value="<?= $edit_data['guest_id'] ?>">
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label>First Name</label>
                <input type="text" name="firstname" value="<?= $edit_data ? $edit_data['firstname'] : '' ?>" required>
            </div>
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" name="lastname" value="<?= $edit_data ? $edit_data['lastname'] : '' ?>" required>
            </div>

            <div class="form-actions">
                <?php if ($edit_data): ?>
                    <button type="submit" name="update" class="btn btn-primary">Update</button>
                    <a href="guest.php" class="btn btn-secondary">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add" class="btn btn-primary">Add</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- TABLE -->
    <table>
        <thead>
            <tr>
                <th>Guest ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($guests) == 0): ?>
                <tr><td colspan="4" class="empty">No guests found.</td></tr>
            <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($guests)): ?>
                <tr>
                    <td><?= $row['guest_id'] ?></td>
                    <td><?= htmlspecialchars($row['firstname']) ?></td>
                    <td><?= htmlspecialchars($row['lastname']) ?></td>
                    <td class="action-cell">
                        <a href="guest.php?edit=<?= $row['guest_id'] ?>" class="btn btn-edit">Edit</a>
                        <a href="guest.php?delete=<?= $row['guest_id'] ?>" class="btn btn-delete"
                           onclick="return confirm('Delete this guest?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>