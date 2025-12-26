<?php 
include_once('connect.php'); 
include_once("headder.php"); 
$con = connectdb();
?>
<style>
    .customer-search-container {
        margin-bottom: 15px;
    }
</style>

<div class="container mt-5" style="padding-top: 70px;">
    <h2 class="mb-4">Customer Payment Details & History</h2>

    <form method="GET">
        <div class="form-group">

            <!-- ✅ Show Search Box only if customer not selected -->
            <?php if (!isset($_GET['cos_id'])): ?>
            <div class="customer-search-container">
                <label>Search Customer</label>
                <input type="text" id="customerSearch" class="form-control" 
                       placeholder="Type to search customers..." onkeyup="filterCustomerOptions()">
            </div>
            <?php endif; ?>

            <!-- ✅ Show Customer Dropdown -->
            <?php if (!isset($_GET['event_id'])): ?>
                <label>Select Customer</label>
                <select name="cos_id" class="form-control" id="customerSelect" onchange="this.form.submit()" required>
                    <option value="">-- Select Customer --</option>
                    <?php
                    $res = $con->query("SELECT id, name, mobile_no FROM customer_details WHERE Active = 1");
                    while ($row = $res->fetch_assoc()) {
                        $selected = (isset($_GET['cos_id']) && $_GET['cos_id'] == $row['id']) ? "selected" : "";
                        echo "<option value='{$row['id']}' $selected class='customer-option'>{$row['name']} - {$row['mobile_no']}</option>";
                    }
                    ?>
                </select>
            <?php endif; ?>
        </div>
    </form>

    <?php
    if (isset($_GET['cos_id'])) {
        $cos_id = (int)$_GET['cos_id'];

        // Customer info
        $cust = $con->query("SELECT name, mobile_no FROM customer_details WHERE id = $cos_id")->fetch_assoc();
        echo "<h4 class='mt-4'>Customer: <strong>{$cust['name']}</strong> (Mobile: {$cust['mobile_no']})</h4><hr>";

        // ✅ Always show event dropdown if customer selected
        $events = $con->query("SELECT Event_id, Event, date FROM event_details WHERE cos_id = $cos_id");
        if ($events->num_rows > 0) {
            echo "<form method='GET' class='mb-4'>";
            echo "<input type='hidden' name='cos_id' value='$cos_id'>";
            echo "<label>Select Event</label>";
            echo "<select name='event_id' class='form-control mb-3' onchange='this.form.submit()' required>";
            echo "<option value=''>-- Select Event --</option>";
            while ($row = $events->fetch_assoc()) {
                $selected = (isset($_GET['event_id']) && $_GET['event_id'] == $row['Event_id']) ? "selected" : "";
                $edate = date("d-M-Y", strtotime($row['date']));
                echo "<option value='{$row['Event_id']}' $selected>{$row['Event']} - $edate</option>";
            }
            echo "</select></form>";
        }

        // Show summary + history only if event is selected
        if (isset($_GET['event_id'])) {
            $event_id = (int)$_GET['event_id'];

            // Get payment details
            $payment_details = $con->query("SELECT Payment_id, total, paid, pending 
                                            FROM payment_details 
                                            WHERE cos_id = $cos_id AND event_id = $event_id");

            if ($payment_details->num_rows > 0) {
                $pd = $payment_details->fetch_assoc();
                $payment_id = $pd['Payment_id']; // ✅ correct ID

                // Summary
                echo "<div class='row mb-4'>
                        <div class='col-md-4'><strong>Total Amount:</strong> ₹ {$pd['total']}</div>
                        <div class='col-md-4'><strong>Amount Paid:</strong> ₹ {$pd['paid']}</div>
                        <div class='col-md-4'><strong>Pending Amount:</strong> ₹ {$pd['pending']}</div>
                      </div>";

                // ✅ History (now linked by Payment_id instead of cos_id)
                $history = $con->query("SELECT method, amount_paid, paid_date 
                                        FROM payment_history 
                                        WHERE payment_id = $payment_id 
                                        ORDER BY paid_date DESC");

                if ($history->num_rows > 0) {
                    echo "<h5 class='mt-4'>Payment History:</h5>";
                    echo "<table class='table table-bordered mt-2'>
                            <thead class='thead-dark'>
                                <tr>
                                    <th>#</th>
                                    <th>Method</th>
                                    <th>Amount Paid</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>";
                    $i = 1;
                    while ($his = $history->fetch_assoc()) {
                        $method = $his['method'] == 0 ? "Cheque" : "Cash";
                        $formatted_date = date("d-m-Y", strtotime($his['paid_date']));
                        echo "<tr>
                                <td>{$i}</td>
                                <td>{$method}</td>
                                <td>₹ {$his['amount_paid']}</td>
                                <td>{$formatted_date}</td>
                              </tr>";
                        $i++;
                    }
                    echo "</tbody></table>";
                } else {
                    echo "<div class='alert alert-info'>No payment history found for this event.</div>";
                }

            } else {
                echo "<div class='alert alert-warning'>No payment record found for this customer and event.</div>";
            }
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
