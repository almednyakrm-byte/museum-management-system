**edit_الزوار.php**

<?php
session_start();

// Validate session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/الزوار.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Check if data exists
if (empty($data)) {
    echo 'Error: Record not found.';
    exit;
}

// Set page title and content
$page_title = 'Edit الزوار';
$page_content = require_once 'inc/header.php';

?>

<!-- Page content -->
<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-8">
        <h2 class="text-slate-900 font-bold text-lg mb-4">Edit الزوار</h2>

        <!-- Form -->
        <form id="edit-form" class="space-y-4">
            <div>
                <label for="name" class="text-slate-900 font-bold">Name:</label>
                <input type="text" id="name" name="name" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" value="<?= $data['name'] ?>">
            </div>
            <div>
                <label for="email" class="text-slate-900 font-bold">Email:</label>
                <input type="email" id="email" name="email" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" value="<?= $data['email'] ?>">
            </div>
            <div>
                <label for="phone" class="text-slate-900 font-bold">Phone:</label>
                <input type="tel" id="phone" name="phone" class="w-full p-2 text-slate-900 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" value="<?= $data['phone'] ?>">
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Save Changes</button>
        </form>
    </div>
</div>

<!-- JavaScript -->
<script>
    // Fetch existing record details via GET
    fetch('../backend/الزوار.php?id=<?= $id ?>')
        .then(response => response.json())
        .then(data => {
            // Populate form fields
            document.getElementById('name').value = data.name;
            document.getElementById('email').value = data.email;
            document.getElementById('phone').value = data.phone;
        })
        .catch(error => console.error(error));

    // Submit form via AJAX PUT request
    document.getElementById('edit-form').addEventListener('submit', event => {
        event.preventDefault();
        const formData = new FormData(event.target);
        fetch('../backend/الزوار.php', {
            method: 'PUT',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'list_الزوار.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
    });
</script>

<?php
$page_content .= require_once 'inc/footer.php';
echo $page_content;
?>


**inc/header.php**

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body>
    <header class="bg-slate-900 py-4">
        <nav class="container mx-auto flex justify-between items-center">
            <h1 class="text-white font-bold text-lg">Admin Panel</h1>
            <ul class="flex items-center space-x-4">
                <li><a href="dashboard.php" class="text-white hover:text-indigo-500">Dashboard</a></li>
                <li><a href="logout.php" class="text-white hover:text-indigo-500">Logout</a></li>
            </ul>
        </nav>
    </header>
    <main class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
        <?= $page_content ?>
    </main>
</body>
</html>


**inc/footer.php**

<footer class="bg-slate-900 py-4">
    <div class="container mx-auto text-center text-white">
        &copy; 2023 Admin Panel. All rights reserved.
    </div>
</footer>


**backend/الزوار.php**

<?php
// Validate session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details from database
$data = array(
    'name' => 'John Doe',
    'email' => 'john.doe@example.com',
    'phone' => '1234567890'
);

// Return data as JSON
header('Content-Type: application/json');
echo json_encode($data);
?>


Note: This code assumes that you have a `backend/الزوار.php` file that fetches the existing record details from the database and returns them as JSON. You'll need to modify this file to match your database schema and query.