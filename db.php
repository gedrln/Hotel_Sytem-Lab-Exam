<?php
$conn = new mysqli("localhost", "root", "");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "CREATE DATABASE IF NOT EXISTS Hotel_Management_DB";
$conn->query($sql);

$conn->select_db("Hotel_Management_DB");


$conn->query("
CREATE TABLE IF NOT EXISTS Guests_Tbl (
    guest_id INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(50),
    lastname VARCHAR(50)
)
");

$conn->query("
CREATE TABLE IF NOT EXISTS Rooms_Tbl (
    room_id INT AUTO_INCREMENT PRIMARY KEY,
    room_type VARCHAR(50),
    price DECIMAL(10,2)
)
");

$conn->query("
CREATE TABLE IF NOT EXISTS Reservation_Tbl (
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    guest_id INT,
    room_id INT,
    date DATE,
    FOREIGN KEY (guest_id) REFERENCES Guests_Tbl(guest_id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES Rooms_Tbl(room_id) ON DELETE CASCADE
)
");

?>