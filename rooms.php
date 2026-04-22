<?php
require 'db.php';

$message = "";

// ADD
if (isset($_POST['add'])) {
    $room_type = mysqli_real_escape_string($conn, $_POST['room_type']);
    $price     = (float) $_POST['price'];

    if ($room_type && $price > 0) {
        $sql = "INSERT INTO Rooms_Tbl (room_type, price) VALUES ('$room_type', $price)";
        mysqli_query($conn, $sql);
        $message = "Room added successfully.";
    } else {
        $message = "All fields are required.";
    }
}

// UPDATE
if (isset($_POST['update'])) {
    $room_id   = (int) $_POST['room_id'];
    $room_type = mysqli_real_escape_string($conn, $_POST['room_type']);
    $price     = (float) $_POST['price'];

    $sql = "UPDATE Rooms_Tbl SET room_type='$room_type', price=$price WHERE room_id=$room_id";
    mysqli_query($conn, $sql);
    $message = "Room updated successfully.";
}

// DELETE
if (isset($_GET['delete'])) {
    $room_id = (int) $_GET['delete'];
    $sql = "DELETE FROM Rooms_Tbl WHERE room_id=$room_id";
    mysqli_query($conn, $sql);
    $message = "Room deleted.";
}

// FETCH for edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $room_id   = (int) $_GET['edit'];
    $result    = mysqli_query($conn, "SELECT * FROM Rooms_Tbl WHERE room_id=$room_id");
    $edit_data = mysqli_fetch_assoc($result);
}

// FETCH all rooms
$rooms = mysqli_query($conn, "SELECT * FROM Rooms_Tbl ORDER BY room_id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Room Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Room Management</h2>
    <a href="index.php" class="btn btn-back">← Back</a>

    <?php if ($message): ?>
        <div class="alert"><?= $message ?></div>
    <?php endif; ?>

    <!-- FORM -->
    <div class="form-box">
        <h3><?= $edit_data ? "Edit Room" : "Add Room" ?></h3>
        <form method="POST">
            <?php if ($edit_data): ?>
                <div class="form-group">
                    <label>Room ID</label>
                    <input type="text" value="<?= $edit_data['room_id'] ?>" disabled>
                    <input type="hidden" name="room_id" value="<?= $edit_data['room_id'] ?>">
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label>Room Type</label>
                <input type="text" name="room_type" value="<?= $edit_data ? $edit_data['room_type'] : '' ?>" required>
            </div>
            <div class="form-group">
                <label>Price</label>
                <input type="number" name="price" step="0.01" value="<?= $edit_data ? $edit_data['price'] : '' ?>" required>
            </div>

            <div class="form-actions">
                <?php if ($edit_data): ?>
                    <button type="submit" name="update" class="btn btn-primary">Update</button>
                    <a href="rooms.php" class="btn btn-secondary">Cancel</a>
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
                <th>Room ID</th>
                <th>Room Type</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($rooms) == 0): ?>
                <tr><td colspan="4" class="empty">No rooms found.</td></tr>
            <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($rooms)): ?>
                <tr>
                    <td><?= $row['room_id'] ?></td>
                    <td><?= htmlspecialchars($row['room_type']) ?></td>
                    <td>₱<?= number_format($row['price'], 2) ?></td>
                    <td class="action-cell">
                        <a href="rooms.php?edit=<?= $row['room_id'] ?>" class="btn btn-edit">Edit</a>
                        <a href="rooms.php?delete=<?= $row['room_id'] ?>" class="btn btn-delete"
                           onclick="return confirm('Delete this room?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>