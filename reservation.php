<?php
require 'db.php';

$message = "";


if (isset($_POST['add'])) {
    $guest_id = (int) $_POST['guest_id'];
    $room_id  = (int) $_POST['room_id'];
    $date     = mysqli_real_escape_string($conn, $_POST['date']);

    if ($guest_id && $room_id && $date) {
        $sql = "INSERT INTO Reservation_Tbl (guest_id, room_id, date) VALUES ($guest_id, $room_id, '$date')";
        mysqli_query($conn, $sql);
        $message = "Reservation added successfully.";
    } else {
        $message = "All fields are required.";
    }
}

if (isset($_POST['update'])) {
    $reservation_id = (int) $_POST['reservation_id'];
    $guest_id       = (int) $_POST['guest_id'];
    $room_id        = (int) $_POST['room_id'];
    $date           = mysqli_real_escape_string($conn, $_POST['date']);

    $sql = "UPDATE Reservation_Tbl SET guest_id=$guest_id, room_id=$room_id, date='$date' WHERE reservation_id=$reservation_id";
    mysqli_query($conn, $sql);
    $message = "Reservation updated successfully.";
}

if (isset($_GET['delete'])) {
    $reservation_id = (int) $_GET['delete'];
    $sql = "DELETE FROM Reservation_Tbl WHERE reservation_id=$reservation_id";
    mysqli_query($conn, $sql);
    $message = "Reservation deleted.";
}

$edit_data = null;
if (isset($_GET['edit'])) {
    $reservation_id = (int) $_GET['edit'];
    $result         = mysqli_query($conn, "SELECT * FROM Reservation_Tbl WHERE reservation_id=$reservation_id");
    $edit_data      = mysqli_fetch_assoc($result);
}

// i fetch ang guest and room
$guests = mysqli_query($conn, "SELECT * FROM Guests_Tbl ORDER BY guest_id ASC");
$rooms  = mysqli_query($conn, "SELECT * FROM Rooms_Tbl ORDER BY room_id ASC");

// gina fetch ang reservation with INNER JOIN
$sql = "SELECT r.reservation_id,
               CONCAT(g.firstname, ' ', g.lastname) AS guest_name,
               rm.room_type,
               r.date,
               rm.price
        FROM Reservation_Tbl r
        INNER JOIN Guests_Tbl g  ON r.guest_id  = g.guest_id
        INNER JOIN Rooms_Tbl rm  ON r.room_id   = rm.room_id
        ORDER BY r.reservation_id ASC";
$reservations = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reservation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Reservation</h2>
    <a href="index.php" class="btn btn-back">← Back</a>

    <?php if ($message): ?>
        <div class="alert"><?= $message ?></div>
    <?php endif; ?>

    <div class="form-box">
        <h3><?= $edit_data ? "Edit Reservation" : "Add Reservation" ?></h3>
        <form method="POST">
            <?php if ($edit_data): ?>
                <div class="form-group">
                    <label>Reservation ID</label>
                    <input type="text" value="<?= $edit_data['reservation_id'] ?>" disabled>
                    <input type="hidden" name="reservation_id" value="<?= $edit_data['reservation_id'] ?>">
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label>Guest</label>
                <select name="guest_id" required>
                    <option value="">-- Select Guest --</option>
                    <?php
                    mysqli_data_seek($guests, 0);
                    while ($g = mysqli_fetch_assoc($guests)):
                        $selected = ($edit_data && $edit_data['guest_id'] == $g['guest_id']) ? 'selected' : '';
                    ?>
                        <option value="<?= $g['guest_id'] ?>" <?= $selected ?>>
                            [<?= $g['guest_id'] ?>] <?= htmlspecialchars($g['firstname'] . ' ' . $g['lastname']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Room</label>
                <select name="room_id" required>
                    <option value="">-- Select Room --</option>
                    <?php
                    mysqli_data_seek($rooms, 0);
                    while ($rm = mysqli_fetch_assoc($rooms)):
                        $selected = ($edit_data && $edit_data['room_id'] == $rm['room_id']) ? 'selected' : '';
                    ?>
                        <option value="<?= $rm['room_id'] ?>" <?= $selected ?>>
                            [<?= $rm['room_id'] ?>] <?= htmlspecialchars($rm['room_type']) ?> — ₱<?= number_format($rm['price'], 2) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Date</label>
                <input type="date" name="date" value="<?= $edit_data ? $edit_data['date'] : '' ?>" required>
            </div>

            <div class="form-actions">
                <?php if ($edit_data): ?>
                    <button type="submit" name="update" class="btn btn-primary">Update</button>
                    <a href="reservation.php" class="btn btn-secondary">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add" class="btn btn-primary">Add</button>
                <?php endif; ?>
            </div>
        </form>
    </div>


    <table>
        <thead>
            <tr>
                <th>Reservation ID</th>
                <th>Guest Name</th>
                <th>Room Type</th>
                <th>Date</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($reservations) == 0): ?>
                <tr><td colspan="6" class="empty">No reservations found.</td></tr>
            <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($reservations)): ?>
                <tr>
                    <td><?= $row['reservation_id'] ?></td>
                    <td><?= htmlspecialchars($row['guest_name']) ?></td>
                    <td><?= htmlspecialchars($row['room_type']) ?></td>
                    <td><?= $row['date'] ?></td>
                    <td>₱<?= number_format($row['price'], 2) ?></td>
                    <td class="action-cell">
                        <a href="reservation.php?edit=<?= $row['reservation_id'] ?>" class="btn btn-edit">Edit</a>
                        <a href="reservation.php?delete=<?= $row['reservation_id'] ?>" class="btn btn-delete"
                           onclick="return confirm('Delete this reservation?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>