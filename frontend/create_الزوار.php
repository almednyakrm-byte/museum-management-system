**create_الزوار.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header
include 'header.php';

// Include navigation
include 'navigation.php';

// Include form
include 'create_form.php';

// Include footer
include 'footer.php';


**create_form.php**

<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-slate-900 text-lg font-bold mb-4">Create الزوار</h2>
    <form id="create-form" class="space-y-4">
        <div>
            <label for="name" class="text-slate-900 block text-sm font-bold mb-2">Name</label>
            <input type="text" id="name" name="name" class="bg-gray-100 border border-gray-300 text-slate-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5" required>
        </div>
        <div>
            <label for="email" class="text-slate-900 block text-sm font-bold mb-2">Email</label>
            <input type="email" id="email" name="email" class="bg-gray-100 border border-gray-300 text-slate-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5" required>
        </div>
        <div>
            <label for="phone" class="text-slate-900 block text-sm font-bold mb-2">Phone</label>
            <input type="tel" id="phone" name="phone" class="bg-gray-100 border border-gray-300 text-slate-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5" required>
        </div>
        <div>
            <label for="address" class="text-slate-900 block text-sm font-bold mb-2">Address</label>
            <textarea id="address" name="address" class="bg-gray-100 border border-gray-300 text-slate-900 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 block w-full p-2.5" required></textarea>
        </div>
        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Create</button>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/الزوار.php',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        window.location.href = 'list_الزوار.php';
                    } else {
                        alert(response.message);
                    }
                }
            });
        });
    });
</script>


**backend/الزوار.php**

<?php
// Check if form data is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input data
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $phone = filter_var($_POST['phone'], FILTER_SANITIZE_STRING);
    $address = filter_var($_POST['address'], FILTER_SANITIZE_STRING);

    // Insert data into database
    $db = new PDO('dsn', 'username', 'password');
    $stmt = $db->prepare('INSERT INTO الزوار (name, email, phone, address) VALUES (:name, :email, :phone, :address)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':address', $address);
    $stmt->execute();

    // Return success message
    echo json_encode(['success' => true, 'message' => 'Record created successfully']);
} else {
    // Return error message
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}