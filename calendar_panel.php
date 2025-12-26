<?php 
include_once('connect.php'); 
include_once("headder.php"); 
$con = connectdb();

$selectedMonth = (int)date('m');
$selectedYear = (int)date('Y');

$monthNames = [
    1 => "January", 2 => "February", 3 => "March",
    4 => "April", 5 => "May", 6 => "June",
    7 => "July", 8 => "August", 9 => "September",
    10 => "October", 11 => "November", 12 => "December"
];
?>

<style>
    .calendar {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 8px;
    }
    .calendar-day {
        height: 60px;
        line-height: 60px;
        text-align: center;
        border-radius: 50%;
        font-weight: bold;
        font-size: 18px;
    }
    .booked {
        background-color: #dc3545;
        color: white;
    }
    .available {
        background-color: #28a745;
        color: white;
    }
    .day-label {
        font-weight: bold;
        text-align: center;
    }
</style>

<div class="container my-5" style="padding-top: 70px;">
    <h2 class="mb-4" id="monthYearHeading">Event Calendar - <?= $monthNames[$selectedMonth] . ' ' . $selectedYear ?></h2>

    <form id="calendarForm" class="row g-3 mb-4">
        <div class="col-md-4">
            <select id="month" name="month" class="form-select">
                <?php foreach ($monthNames as $num => $name): ?>
                    <option value="<?= $num ?>" <?= ($num == $selectedMonth) ? 'selected' : '' ?>><?= $name ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <select id="year" name="year" class="form-select">
                <?php for ($y = date('Y') - 5; $y <= date('Y') + 5; $y++): ?>
                    <option value="<?= $y ?>" <?= ($y == $selectedYear) ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>
    </form>

    <div class="calendar mb-2" id="calendarGrid">
        <!-- Loaded dynamically -->
    </div>

    <div class="d-flex mt-3">
        <div class="me-4">
            <span class="calendar-day booked" style="display: inline-block; width: 30px; height: 30px; font-size:14px;">&nbsp;</span> Booked
        </div>
        <div>
            <span class="calendar-day available" style="display: inline-block; width: 30px; height: 30px; font-size:14px;">&nbsp;</span> Available
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function loadCalendar() {
        const month = document.getElementById('month').value;
        const year = document.getElementById('year').value;

        fetch('calendar.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `month=${month}&year=${year}`
        })
        .then(res => res.json())
        .then(data => {
            document.getElementById('calendarGrid').innerHTML = data.calendarHtml;
            document.getElementById('monthYearHeading').textContent = 'Event Calendar - ' + data.monthYear;
        })
        .catch(err => {
            document.getElementById('calendarGrid').innerHTML = "<div class='text-danger'>Error loading calendar</div>";
            console.error("AJAX Error:", err);
        });
    }

    loadCalendar();
    document.getElementById('month').addEventListener('change', loadCalendar);
    document.getElementById('year').addEventListener('change', loadCalendar);
});
</script>
