**create_المتطوعين.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../backend/db.php';

// Check if form has been submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (empty($name) || empty($email) || empty($phone) || empty($address)) {
        $error = 'Please fill in all fields';
    } else {
        // Insert data into database
        $sql = "INSERT INTO المتطوعين (name, email, phone, address) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ssss', $name, $email, $phone, $address);
        $stmt->execute();
        $stmt->close();

        // Redirect back to list page
        header('Location: list_المتطوعين.php');
        exit;
    }
}

// Include header
require_once '../backend/header.php';

// Include form
?>

<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-slate-900 font-bold text-lg mb-4">Create New المتطوع</h2>
    <form id="create-form" class="space-y-4" method="POST">
        <div class="flex flex-col">
            <label for="name" class="text-slate-900 font-bold">Name:</label>
            <input type="text" id="name" name="name" class="w-full p-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <div class="flex flex-col">
            <label for="email" class="text-slate-900 font-bold">Email:</label>
            <input type="email" id="email" name="email" class="w-full p-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <div class="flex flex-col">
            <label for="phone" class="text-slate-900 font-bold">Phone:</label>
            <input type="tel" id="phone" name="phone" class="w-full p-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <div class="flex flex-col">
            <label for="address" class="text-slate-900 font-bold">Address:</label>
            <input type="text" id="address" name="address" class="w-full p-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
        </div>
        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Create</button>
    </form>
</div>

<?php
// Include footer
require_once '../backend/footer.php';
?>


**create_المتطوعين.js**
javascript
$(document).ready(function() {
    $('#create-form').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        $.ajax({
            type: 'POST',
            url: '../backend/المتطوعين.php',
            data: formData,
            success: function(response) {
                if (response === 'success') {
                    window.location.href = 'list_المتطوعين.php';
                } else {
                    alert('Error creating new المتطوع');
                }
            }
        });
    });
});


**Note:** Make sure to replace `../backend/db.php` and `../backend/header.php` and `../backend/footer.php` with the actual paths to your database connection file and header/footer files. Also, make sure to update the `list_المتطوعين.php` path in the JavaScript code to match the actual path to your list page.