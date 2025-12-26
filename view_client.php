<?php 
session_start();
include_once('connect.php'); 
include_once("headder.php"); 
?>
<style>
    .customer-search-container {
        margin-bottom: 15px;
    }
    .history-row {
        background: #f9f9f9;
        font-size: 0.9em;
    }
</style>

<div class="container mt-5" style="padding-top: 70px;">
    <h2 class="mb-4">View Client Details</h2>

    <form method="GET">
        <div class="form-group">
            <?php if (!isset($_GET['id'])): ?>
            <div class="customer-search-container">
                <label>Search Client</label>
                <input type="text" id="customerSearch" class="form-control" 
                       placeholder="Type to search clients..." onkeyup="filterCustomerOptions()">
            </div>
            <?php endif; ?>

            <label>Select Client</label>
            <select name="id" class="form-control" id="customerSelect" onchange="this.form.submit()" required>
                <option value="">-- Select Client --</option>
                <?php
                $con = connectdb();
                $res = $con->query("SELECT id, name, mobile_no FROM customer_details WHERE Active = 1");
                while ($row = $res->fetch_assoc()) {
                    $selected = (isset($_GET['id']) && $_GET['id'] == $row['id']) ? "selected" : "";
                    echo "<option value='{$row['id']}' $selected class='customer-option'>{$row['name']} - {$row['mobile_no']}</option>";
                }
                ?>
            </select>
        </div>
    </form>

    <?php
    if (isset($_GET['id'])) {
        $cos_id = (int)$_GET['id'];

        // Fetch client info
        $cust = $con->query("SELECT * FROM customer_details WHERE id = $cos_id")->fetch_assoc();
        echo "<h4 class='mt-4'>Client: <strong>{$cust['name']}</strong> (Mobile: <strong>{$cust['mobile_no']}</strong>)</h4><hr>";

        // Show basic info
        echo "<table class='table table-bordered mt-3'>
                <tr><th>Email</th><td>{$cust['email_id']}</td></tr>
                <tr><th>Address</th><td>{$cust['address']}</td></tr>
                <tr><th>Aadhar No</th><td>{$cust['adhar_no']}</td></tr>
                <tr><th>Reference</th><td>{$cust['reference']}</td></tr>
                <tr><th>Status</th><td>" . ($cust['Active'] ? '<span class=\"badge bg-success\">Active</span>' : '<span class=\"badge bg-danger\">Inactive</span>') . "</td></tr>
              </table>";

        // Fetch events with payments
        $query = "
            SELECT e.Event_id, e.Event, e.description, e.date, 
                   p.total, p.paid, p.pending, p.Payment_id
            FROM event_details e
            LEFT JOIN payment_details p ON e.Event_id = p.event_id
            WHERE e.cos_id = $cos_id
            ORDER BY e.date DESC
        ";
        $events = $con->query($query);

        if ($events->num_rows > 0) {
            echo "<h5 class='mt-4'>Booked Events with Payments:</h5>";
            echo "<table class='table table-bordered mt-2'>
                    <thead class='thead-dark'>
                        <tr>
                            <th>#</th>
                            <th>Event Name</th>
                            <th>Description</th>
                            <th>Event Date</th>
                            <th>Total</th>
                            <th>Paid</th>
                            <th>Pending</th>
                        </tr>
                    </thead>
                    <tbody>";
            $i = 1;
            while ($event = $events->fetch_assoc()) {
                $event_date = date("d-m-Y", strtotime($event['date']));
                echo "<tr>
                        <td>{$i}</td>
                        <td>{$event['Event']}</td>
                        <td>{$event['description']}</td>
                        <td>{$event_date}</td>
                        <td>" . ($event['total'] ?? '-') . "</td>
                        <td>" . ($event['paid'] ?? '-') . "</td>
                        <td>" . ($event['pending'] ?? '-') . "</td>
                      </tr>";

                // Fetch payment history if available
                if (!empty($event['Payment_id'])) {
                    $hist = $con->query("SELECT amount_paid, paid_date FROM payment_history WHERE payment_id = {$event['Payment_id']} ORDER BY paid_date DESC");
                    if ($hist->num_rows > 0) {
                        while ($h = $hist->fetch_assoc()) {
                            echo "<tr class='history-row'>
                                    <td></td>
                                    <td colspan='2'>Payment History</td>
                                    <td>{$h['paid_date']}</td>
                                    <td colspan='2'>Amount Paid</td>
                                    <td>{$h['amount_paid']}</td>
                                  </tr>";
                        }
                    }
                }

                $i++;
            }
            echo "</tbody></table>";
        } else {
            echo "<div class='alert alert-info mt-3'>No event bookings or payments found for this client.</div>";
        }
    }
    ?>
</div>

<script>
function filterCustomerOptions() {
    const input = document.getElementById('customerSearch');
    const filter = input.value.toLowerCase();
    const options = document.querySelectorAll('.customer-option');
    
    options.forEach(option => {
        const text = option.text.toLowerCase();
        option.style.display = text.includes(filter) ? "" : "none";
    });
}
</script>
</body>
</html>
