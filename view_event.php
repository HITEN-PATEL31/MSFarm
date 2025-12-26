<?php 
include_once('connect.php'); 
include_once("headder.php"); 
?>
<style>
    .customer-search-container {
        margin-bottom: 15px;
    }
</style>

<div class="container mt-5" style="padding-top: 70px;">
    <h2 class="mb-4">Customer Event Booking Details</h2>

    <!-- 🔍 Date Filter Form -->
    <form method="GET" class="mb-4">
        <div class="row">
            <div class="col-md-3">
                <label><strong>Search by Date:</strong></label>
                <input type="date" name="event_date" class="form-control" 
                       value="<?php echo isset($_GET['event_date']) ? $_GET['event_date'] : ''; ?>">
            </div>

            <div class="col-md-3">
                <label><strong>Search by Customer (optional):</strong></label>
                <select name="cos_id" class="form-control" id="customerSelect">
                    <option value="">-- All Customers --</option>
                    <?php
                    $con = connectdb();
                    $res = $con->query("SELECT id, name, mobile_no FROM customer_details WHERE Active = 1");
                    while ($row = $res->fetch_assoc()) {
                        $selected = (isset($_GET['cos_id']) && $_GET['cos_id'] == $row['id']) ? "selected" : "";
                        echo "<option value='{$row['id']}' $selected>{$row['name']} - {$row['mobile_no']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary mr-2">Filter</button>
                <a href="?" class="btn btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    <?php
    $con = connectdb();

    // --- Prepare Query Based on Filters ---
    $query = "SELECT e.Event, e.description, e.date, c.name AS customer_name, c.mobile_no 
              FROM event_details e 
              JOIN customer_details c ON e.cos_id = c.id 
              WHERE 1";

    if (!empty($_GET['event_date'])) {
        $event_date = $_GET['event_date'];
        $query .= " AND e.date = '$event_date'";
    }

    if (!empty($_GET['cos_id'])) {
        $cos_id = (int)$_GET['cos_id'];
        $query .= " AND e.cos_id = $cos_id";
    }

    $query .= " ORDER BY e.date DESC";

    $events = $con->query($query);

    if ($events->num_rows > 0) {
        echo "<h5 class='mt-4'>Event Results:</h5>";
        echo "<table class='table table-bordered mt-2'>
                <thead class='thead-dark'>
                    <tr>
                        <th>#</th>
                        <th>Customer Name</th>
                        <th>Mobile No</th>
                        <th>Event Name</th>
                        <th>Description</th>
                        <th>Event Date</th>
                    </tr>
                </thead>
                <tbody>";
        $i = 1;
        while ($event = $events->fetch_assoc()) {
            $event_date = date("d-m-Y", strtotime($event['date']));
            echo "<tr>
                    <td>{$i}</td>
                    <td>{$event['customer_name']}</td>
                    <td>{$event['mobile_no']}</td>
                    <td>{$event['Event']}</td>
                    <td>{$event['description']}</td>
                    <td>{$event_date}</td>
                  </tr>";
            $i++;
        }
        echo "</tbody></table>";
    } else {
        echo "<div class='alert alert-info mt-3'>No events found for the selected filters.</div>";
    }
    ?>
</div>
</body>
</html>
