<?php 
include_once('connect.php');
include_once("headder.php"); 
$con = connectdb();
?>

<div class="container my-5" style="padding-top: 70px;">
  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-header bg-dark text-white rounded-top-4">
      <h2 class="mb-0">Cheque & Add Payment</h2>
    </div>
    <div class="card-body bg-light rounded-bottom-4">

      <!-- Customer Dropdown -->
      <form method="GET" class="mb-4">
        <div class="mb-3">
          <label>Select Customer</label>
          <?php if (!isset($_GET['cos_id'])): ?>
            <input type="text" id="customerSearch" class="form-control mb-2" placeholder="Search Customer..." onkeyup="filterCustomers()">
          <?php endif; ?>

          <select id="customerDropdown" name="cos_id" class="form-control" onchange="this.form.submit()" required>
            <option value="">-- Select Customer --</option>
            <?php
            $customers = $con->query("SELECT id, name, mobile_no FROM customer_details WHERE Active = 1");
            while ($row = $customers->fetch_assoc()) {
              $selected = (isset($_GET['cos_id']) && $_GET['cos_id'] == $row['id']) ? "selected" : "";
              echo "<option value='{$row['id']}' $selected>{$row['name']} - {$row['mobile_no']}</option>";
            }
            ?>
          </select>
        </div>
      </form>

      <?php
      if (isset($_GET['cos_id'])) {
        $cos_id = (int)$_GET['cos_id'];
        $cust = $con->query("SELECT name, mobile_no FROM customer_details WHERE id = $cos_id")->fetch_assoc();
        echo "<div class='alert alert-info'>Customer: <strong>{$cust['name']}</strong> (Mobile: <strong>{$cust['mobile_no']}</strong>)</div>";

        // Event selection
        $events = $con->query("SELECT Event_id, Event, date FROM event_details WHERE cos_id = $cos_id");
        if ($events->num_rows > 0) {
          echo '<form method="GET" class="mb-4">';
          echo "<input type='hidden' name='cos_id' value='$cos_id'>";
          echo "<label>Select Event</label><select name='event_id' class='form-control mb-3' onchange='this.form.submit()' required>";
          echo "<option value=''>-- Select Event --</option>";
          while ($row = $events->fetch_assoc()) {
            $selected = (isset($_GET['event_id']) && $_GET['event_id'] == $row['Event_id']) ? "selected" : "";
            $edate = date("d-M-Y", strtotime($row['date']));
            echo "<option value='{$row['Event_id']}' $selected>{$row['Event']} - $edate</option>";
          }
          echo "</select></form>";
        }

        // If event selected
        if (isset($_GET['event_id'])) {
          $event_id = (int)$_GET['event_id'];

          // Check if payment already exists
          $stmt = $con->prepare("SELECT * FROM payment_details WHERE cos_id = ? AND event_id = ?");
          $stmt->bind_param("ii", $cos_id, $event_id);
          $stmt->execute();
          $result = $stmt->get_result();
          $payment = $result->fetch_assoc();
          $is_existing = $payment ? true : false;
      ?>

      <!-- Payment Form -->
      <form method="POST">
        <input type="hidden" name="cos_id" value="<?= $cos_id ?>">
        <input type="hidden" name="event_id" value="<?= $event_id ?>">
        <?php if ($is_existing): ?>
          <input type="hidden" name="payment_id" value="<?= $payment['Payment_id'] ?>">
        <?php endif; ?>

        <div class="mb-3">
          <label>Payment Method</label>
          <select name="method" class="form-control" required>
            <option value="0">Cheque</option>
            <option value="1">Cash</option>
          </select>
        </div>

        <?php if ($is_existing): ?>
          <div class="mb-3">
            <label>Amount Paid</label>
            <input type="number" step="0.01" name="paid" class="form-control" required>
          </div>
          <button type="submit" name="submit_existing" class="btn btn-primary">Submit Payment</button>
        <?php else: ?>
          <div class="mb-3">
            <label>Total Amount</label>
            <input type="number" step="0.01" name="total" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Amount Paid Now</label>
            <input type="number" step="0.01" name="paid" class="form-control" required>
          </div>
          <button type="submit" name="submit_new" class="btn btn-primary">Submit Payment</button>
        <?php endif; ?>
      </form>

      <?php
          // Show payment history if exists
          if ($is_existing) {
            $payment_id = $payment['Payment_id'];
            $history = $con->query("SELECT * FROM payment_history WHERE payment_id = $payment_id ORDER BY paid_date ASC");
            if ($history->num_rows > 0) {
              echo "<h5 class='mt-4'>Payment History</h5>";
              echo "<table class='table table-bordered'>";
              echo "<thead class='table-dark'><tr><th>#</th><th>Method</th><th>Amount</th><th>Date</th></tr></thead><tbody>";
              $i=1;
              while ($row = $history->fetch_assoc()) {
                $method = ($row['method']==0) ? "Cheque" : "Cash";
                echo "<tr>
                        <td>{$i}</td>
                        <td>{$method}</td>
                        <td>{$row['amount_paid']}</td>
                        <td>{$row['paid_date']}</td>
                      </tr>";
                $i++;
              }
              echo "</tbody></table>";
            }
          }
        } // end event_id
      } // end cos_id
      ?>

      <!-- Payment Logic -->
      <?php
      // For existing payment
      if (isset($_POST['submit_existing'])) {
        $payment_id = (int)$_POST['payment_id'];
        $method = (int)$_POST['method'];
        $paid = (float)$_POST['paid'];
        $date = date("Y-m-d");

        // Insert into history
        $stmt = $con->prepare("INSERT INTO payment_history (payment_id, method, amount_paid, paid_date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iids", $payment_id, $method, $paid, $date);
        $stmt->execute();
        $stmt->close();

        // Recalculate totals
        $res1 = $con->query("SELECT SUM(amount_paid) AS total_paid FROM payment_history WHERE payment_id = $payment_id");
        $total_paid = ($res1->fetch_assoc())['total_paid'];

        $res2 = $con->query("SELECT total FROM payment_details WHERE Payment_id = $payment_id");
        $total = ($res2->fetch_assoc())['total'];
        $pending = $total - $total_paid;

        $stmt2 = $con->prepare("UPDATE payment_details SET paid = ?, pending = ? WHERE Payment_id = ?");
        $stmt2->bind_param("ddi", $total_paid, $pending, $payment_id);
        echo $stmt2->execute()
          ? "<div class='alert alert-success mt-3'>Payment updated successfully.</div>"
          : "<div class='alert alert-danger mt-3'>Error: {$stmt2->error}</div>";
        $stmt2->close();
      }

      // For new payment (first time)
      if (isset($_POST['submit_new'])) {
        $cos_id = (int)$_POST['cos_id'];
        $event_id = (int)$_POST['event_id'];
        $method = (int)$_POST['method'];
        $total = (float)$_POST['total'];
        $paid = (float)$_POST['paid'];
        $pending = $total - $paid;
        $date = date("Y-m-d");

        // Insert into payment_details
        $stmt1 = $con->prepare("INSERT INTO payment_details (event_id, cos_id, total, paid, pending) VALUES (?, ?, ?, ?, ?)");
        $stmt1->bind_param("iiddd", $event_id, $cos_id, $total, $paid, $pending);
        $stmt1->execute();
        $payment_id = $stmt1->insert_id; // capture Payment_id
        $stmt1->close();

        // Insert first installment into history
        $stmt2 = $con->prepare("INSERT INTO payment_history (payment_id, method, amount_paid, paid_date) VALUES (?, ?, ?, ?)");
        $stmt2->bind_param("iids", $payment_id, $method, $paid, $date);

        echo $stmt2->execute()
          ? "<div class='alert alert-success mt-3'>✅ New payment record created and first installment saved in history.</div>"
          : "<div class='alert alert-danger mt-3'>❌ Error: {$stmt2->error}</div>";
        $stmt2->close();
      }
      ?>
    </div>
  </div>
</div>

<script>
function filterCustomers() {
  const input = document.getElementById('customerSearch');
  const filter = input.value.toLowerCase();
  const dropdown = document.getElementById('customerDropdown');
  const options = dropdown.options;

  for (let i = 1; i < options.length; i++) {
    const text = options[i].text.toLowerCase();
    options[i].style.display = text.includes(filter) ? '' : 'none';
  }
}
</script>

</body>
</html>
