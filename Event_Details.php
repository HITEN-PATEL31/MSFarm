<?php 
include_once('connect.php'); 
include_once("headder.php"); 
$con = connectdb();
?>

<style>
    .customer-search-container {
        margin-bottom: 15px;
    }
    #eventFormSection {
        display: none;
    }
</style>

<div class="container my-5" style="padding-top: 70px;"> 
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-dark text-white rounded-top-4">
            <h2 class="mb-0">Event Booking Form</h2>
        </div>
        <div class="card-body bg-light rounded-bottom-4">

            <!-- Step 1: Customer Search & Select -->
            <div id="customerSelectSection">
                <div class="customer-search-container">
                    <label>Search Customer</label>
                    <input type="text" id="customerSearch" class="form-control mb-2" placeholder="Search Customer..." onkeyup="filterCustomerOptions()">
                </div>

                <label>Select Customer (Name - Mobile No)</label>
                <select id="cos_id" class="form-select customer-dropdown">
                    <option value="">-- Select Customer --</option>
                    <?php
                    $result = $con->query("SELECT id, name, mobile_no FROM customer_details WHERE Active = 1");
                    while ($row = $result->fetch_assoc()) {
                        echo "<option value='{$row['id']}' class='customer-option'>{$row['name']} - {$row['mobile_no']}</option>";
                    }
                    ?>
                </select>
            </div>

            <!-- Step 2: Event Form -->
            <div id="eventFormSection">
                <div id="selectedCustomerName" class="mb-3 d-flex justify-content-between align-items-center"></div>

                <form id="eventForm" method="POST">
                    <input type="hidden" name="cos_id" id="hiddenCosId">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="event" class="form-label">Event Name:</label>
                            <input type="text" class="form-control" id="event" name="event" required>
                        </div>

                        <div class="col-md-6">
                            <label for="date" class="form-label">Date:</label>
                            <input type="date" class="form-control" id="date" name="date" required>
                        </div>

                        <div class="col-md-12">
                            <label for="des" class="form-label">Description:</label>
                            <input type="text" class="form-control" id="des" name="des" required>
                        </div>
                    </div>

                    <div class="mt-4 d-grid">
                        <button type="submit" class="btn btn-dark btn-lg">Submit Event</button>
                    </div>
                </form>
            </div>

            <div id="responseArea" class="mt-4"></div>
        </div>
    </div>
</div>

<script>
// --- Restrict date to today or future only ---
document.addEventListener("DOMContentLoaded", function() {
    const dateInput = document.getElementById("date");
    const today = new Date().toISOString().split("T")[0];
    dateInput.min = today;  // Set min date to today
});

// --- Customer Search Filter ---
function filterCustomerOptions() {
    const input = document.getElementById('customerSearch');
    const filter = input.value.toLowerCase();
    const options = document.querySelectorAll('.customer-option');

    options.forEach(option => {
        const text = option.text.toLowerCase();
        option.style.display = text.includes(filter) ? '' : 'none';
    });
}

// --- Show Event Form on Customer Selection ---
document.getElementById("cos_id").addEventListener("change", function () {
    const selectedId = this.value;
    const selectedText = this.options[this.selectedIndex].text;

    if (selectedId) {
        document.getElementById("customerSelectSection").style.display = "none";
        document.getElementById("eventFormSection").style.display = "block";
        document.getElementById("hiddenCosId").value = selectedId;

        document.getElementById("selectedCustomerName").innerHTML = `
            <div><strong>Selected Customer:</strong> ${selectedText}</div>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="changeCustomer()">Change Customer</button>
        `;
    }
});

// --- Reset Selection ---
function changeCustomer() {
    document.getElementById("eventForm").reset();
    document.getElementById("cos_id").value = "";
    document.getElementById("customerSearch").value = "";
    document.getElementById("eventFormSection").style.display = "none";
    document.getElementById("customerSelectSection").style.display = "block";
}

// --- Submit form via AJAX ---
document.getElementById("eventForm").addEventListener("submit", function (e) {
    e.preventDefault();

    const dateInput = document.getElementById("date");
    const today = new Date().toISOString().split("T")[0];
    if (dateInput.value < today) {
        alert("You cannot select a past date!");
        return;
    }

    const formData = new FormData(this);

    fetch("submit_event.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById("responseArea").innerHTML = data;
        this.reset();
    })
    .catch(err => {
        document.getElementById("responseArea").innerHTML = "<div class='alert alert-danger'>Error submitting event.</div>";
    });
});
</script>
</body>
</html>
