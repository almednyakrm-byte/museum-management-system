<?php
session_start();

// Check if user is authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة المتاحف</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center p-4 bg-slate-900 text-white">
        <h1 class="text-3xl font-bold">نظام إدارة المتاحف</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
    </div>
    <div class="flex justify-center items-center p-4 bg-white rounded-lg shadow-md">
        <div class="glassmorphism-card w-full max-w-md p-4">
            <h2 class="text-2xl font-bold mb-4">مرحباً بكم في نظام إدارة المتاحف</h2>
            <div class="flex flex-wrap justify-center items-center mb-4">
                <div class="w-full md:w-1/2 xl:w-1/3 p-4">
                    <div class="glassmorphism-card bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold mb-2">المتاحف</h3>
                        <p id="museums-count" class="text-lg font-bold mb-4"></p>
                    </div>
                </div>
                <div class="w-full md:w-1/2 xl:w-1/3 p-4">
                    <div class="glassmorphism-card bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold mb-2">المعروضات</h3>
                        <p id="exhibits-count" class="text-lg font-bold mb-4"></p>
                    </div>
                </div>
                <div class="w-full md:w-1/2 xl:w-1/3 p-4">
                    <div class="glassmorphism-card bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold mb-2">الزوار</h3>
                        <p id="visitors-count" class="text-lg font-bold mb-4"></p>
                    </div>
                </div>
                <div class="w-full md:w-1/2 xl:w-1/3 p-4">
                    <div class="glassmorphism-card bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold mb-2">المتطوعين</h3>
                        <p id="volunteers-count" class="text-lg font-bold mb-4"></p>
                    </div>
                </div>
            </div>
            <div class="flex justify-center items-center mb-4">
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='museums.php'">إدارة المتاحف</button>
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="location.href='exhibits.php'">إدارة المعروضات</button>
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="location.href='volunteers.php'">إدارة المتطوعين</button>
                <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded ml-4" onclick="location.href='visitors.php'">إدارة الزوار</button>
            </div>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('museums-count').innerHTML = data.museums_count;
                document.getElementById('exhibits-count').innerHTML = data.exhibits_count;
                document.getElementById('visitors-count').innerHTML = data.visitors_count;
                document.getElementById('volunteers-count').innerHTML = data.volunteers_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a session check to redirect to the login page if the user is not authenticated. It also uses a glassmorphism card layout with a specific color palette. The stats are fetched dynamically via a Javascript API call from the backend files.