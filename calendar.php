<?php
include_once('connect.php');
$con = connectdb();

header('Content-Type: application/json');

// Validate input
$selectedMonth = isset($_POST['month']) ? (int)$_POST['month'] : date('m');
$selectedYear = isset($_POST['year']) ? (int)$_POST['year'] : date('Y');

// Month names
$monthNames = [
    1 => "January", 2 => "February", 3 => "March", 4 => "April",
    5 => "May", 6 => "June", 7 => "July", 8 => "August",
    9 => "September", 10 => "October", 11 => "November", 12 => "December"
];

// Fetch booked dates
$bookedDates = [];
$sql = "SELECT DISTINCT DATE(date) as booked_date FROM event_details WHERE MONTH(date) = ? AND YEAR(date) = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("ii", $selectedMonth, $selectedYear);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $bookedDates[] = $row['booked_date'];
}
$stmt->close();

// Build calendar grid
$output = '';
$days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
foreach ($days as $day) {
    $output .= "<div class='day-label'>$day</div>";
}

$firstDayOfMonth = "$selectedYear-" . str_pad($selectedMonth, 2, "0", STR_PAD_LEFT) . "-01";
$firstWeekday = date('w', strtotime($firstDayOfMonth));
$totalDays = date('t', strtotime($firstDayOfMonth));

// Empty cells
for ($i = 0; $i < $firstWeekday; $i++) {
    $output .= "<div></div>";
}

// Days
for ($day = 1; $day <= $totalDays; $day++) {
    $fullDate = "$selectedYear-" . str_pad($selectedMonth, 2, "0", STR_PAD_LEFT) . "-" . str_pad($day, 2, "0", STR_PAD_LEFT);
    $class = in_array($fullDate, $bookedDates) ? 'booked' : 'available';
    $output .= "<div class='calendar-day $class'>$day</div>";
}

// Return JSON
echo json_encode([
    'monthYear' => $monthNames[$selectedMonth] . ' ' . $selectedYear,
    'calendarHtml' => $output
]);
