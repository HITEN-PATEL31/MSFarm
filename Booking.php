<?php 
include_once('connect.php'); 
include_once("headder.php"); 

$con = connectdb();
if ($con->connect_error) {
    die("<div class='alert alert-danger mt-5'>❌ DB Connection failed: " . $con->connect_error . "</div>");
}
?>

<div class="container my-5" style="padding-top: 70px;"> 
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-dark text-white rounded-top-4">
            <h2 class="mb-0">Add New Customer</h2>
        </div>
        <div class="card-body bg-light rounded-bottom-4">
            <form method="POST" action="">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="c_name" class="form-label">Full Name:</label>
                        <input type="text" class="form-control" id="c_name" name="c_name" required>
                    </div>

                    <div class="col-md-6">
                        <label for="mob_no" class="form-label">Mobile No:</label>
                        <input type="text" class="form-control" id="mob_no" name="mob_no" maxlength="10" required>
                    </div>

                    <div class="col-md-12">
                        <label for="Address" class="form-label">Address:</label>
                        <input type="text" class="form-control" id="Address" name="Address" required>
                    </div>

                    <div class="col-md-6">
                        <label for="Adhar_no" class="form-label">Aadhar No:</label>
                        <input type="text" class="form-control" id="Adhar_no" name="Adhar_no" maxlength="12" required>
                    </div>

                    <div class="col-md-6">
                        <label for="gender" class="form-label">Gender:</label>
                        <select class="form-select" id="gender" name="gender" required>
                            <option value="" disabled selected>Select gender</option>
                            <option value="0">Male</option>
                            <option value="1">Female</option>
                            <option value="2">Other</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="email_id" class="form-label">Email ID:</label>
                        <input type="email" class="form-control" id="email_id" name="email_id" required>
                    </div>

                    <div class="col-md-6">
                        <label for="reference" class="form-label">Reference:</label>
                        <input type="text" class="form-control" id="reference" name="reference" required>
                    </div>

                    <div class="col-md-6">
                        <label for="administrator_id" class="form-label">Administrator:</label>
                        <select class="form-select" id="administrator_id" name="administrator_id" required>
                            <option value="" disabled selected>Select Admin</option>
                            <?php
                            $admins = $con->query("SELECT id, name FROM admistrator_details");
                            while ($a = $admins->fetch_assoc()) {
                                echo "<option value='{$a['id']}'>{$a['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="form-check mt-3">
                    <input type="checkbox" name="Active" class="form-check-input" id="Active" checked>
                    <label class="form-check-label" for="Active">Active</label>
                </div>

                <div class="mt-4 d-grid">
                    <button type="submit" name="submit" class="btn btn-dark btn-lg">➕ Add Customer</button>
                </div>
            </form>

<?php
if (isset($_POST['submit'])) {
    $c_name   = $_POST['c_name'];
    $mob_no   = $_POST['mob_no'];
    $address  = $_POST['Address'];
    $adh_no   = $_POST['Adhar_no'];
    $gender   = (int) $_POST['gender'];
    $email    = $_POST['email_id'];
    $ref      = $_POST['reference'];
    $admin_id = (int) $_SESSION['admin_id'];
    $active   = isset($_POST['Active']) ? 1 : 0;

    // Check for duplicate mobile or Aadhar
    $check_stmt = $con->prepare("SELECT id FROM customer_details WHERE mobile_no = ? OR adhar_no = ?");
    $check_stmt->bind_param("ss", $mob_no, $adh_no);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        echo "<div class='alert alert-warning mt-4'>⚠️ Customer already exists with the same Mobile or Aadhar number.</div>";
    } else {
        $stmt = $con->prepare("INSERT INTO customer_details 
            (name, mobile_no, address, adhar_no, gender, email_id, reference, administrator_id, Active) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            echo "<div class='alert alert-danger mt-4'>❌ Prepare failed: " . $con->error . "</div>";
        } else {
            $stmt->bind_param("ssssissii", $c_name, $mob_no, $address, $adh_no, $gender, $email, $ref, $admin_id, $active);
            if ($stmt->execute()) {
                echo "<div class='alert alert-success mt-4'>✅ Customer successfully added!</div>";
            } else {
                echo "<div class='alert alert-danger mt-4'>❌ Insert failed: " . $stmt->error . "</div>";
            }
            $stmt->close();
        }
    }
    $check_stmt->close();
}
$con->close();
?>
        </div>
    </div>
</div>
