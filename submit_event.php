<?php
include_once('connect.php');
$con = connectdb();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cos_id = $_POST['cos_id'];
    $event = $_POST['event'];
    $des = $_POST['des'];
    $date = $_POST['date'];

    $check = $con->prepare("SELECT c.name, c.mobile_no FROM event_details e JOIN customer_details c ON e.cos_id = c.id WHERE e.date = ?");
    $check->bind_param("s", $date);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $booked = $res->fetch_assoc();
        echo "<div class='alert alert-warning'>This date is already booked by <strong>{$booked['name']}</strong> (Mobile: <strong>{$booked['mobile_no']}</strong>).</div>";
    } else {
        $stmt = $con->prepare("INSERT INTO event_details (cos_id, Event, description, date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $cos_id, $event, $des, $date);
        if ($stmt->execute()) {
            echo "<div class='alert alert-success'>Event booked successfully!</div>";
        } else {
            echo "<div class='alert alert-danger'>Error: {$stmt->error}</div>";
        }
    }
}
?>
