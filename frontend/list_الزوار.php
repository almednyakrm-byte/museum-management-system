**list_الزوار.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الزوار</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f7f7f7;
        }
        .header {
            background-color: #1a1d23;
            color: #fff;
        }
        .header a {
            color: #fff;
        }
        .header a:hover {
            color: #ccc;
        }
        .table {
            border-collapse: collapse;
            width: 100%;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #f0f0f0;
        }
        .search-bar {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 50%;
        }
    </style>
</head>
<body>
    <div class="header">
        <nav class="container mx-auto p-4 flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold">المنصة</a>
            <div class="flex items-center">
                <p class="mr-2">مرحباً, <?= $_SESSION['username'] ?></p>
                <a href="logout.php" class="text-red-500 hover:text-red-700">تسجيل الخروج</a>
            </div>
        </nav>
    </div>
    <div class="container mx-auto p-4 mt-4">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold">الزوار</h2>
            <a href="create_الزوار.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إضافة جديد</a>
        </div>
        <div class="search-bar">
            <input type="search" id="search" placeholder="بحث...">
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>اسم الزائر</th>
                    <th>تاريخ الزيارة</th>
                    <th>حالة الزيارة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody id="records">
                <!-- Records will be loaded here -->
            </tbody>
        </table>
    </div>

    <script>
        // Search bar filtering
        const searchInput = document.getElementById('search');
        const records = document.getElementById('records');

        searchInput.addEventListener('input', () => {
            const searchQuery = searchInput.value.toLowerCase();
            const recordsHtml = Array.from(records.children).filter(record => {
                const text = record.textContent.toLowerCase();
                return text.includes(searchQuery);
            }).map(record => record.outerHTML);
            records.innerHTML = recordsHtml.join('');
        });

        // Fetch records from backend
        fetch('../backend/الزوار.php')
            .then(response => response.json())
            .then(data => {
                const recordsHtml = data.map(record => {
                    return `
                        <tr>
                            <td>${record.اسم_الزائر}</td>
                            <td>${record.تاريخ_الزيارة}</td>
                            <td>${record.حالة_الزيارة}</td>
                            <td>
                                <a href="edit_الزوار.php?id=${record.id}" class="text-blue-500 hover:text-blue-700">تعديل</a>
                                <button class="text-red-500 hover:text-red-700" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        </tr>
                    `;
                }).join('');
                records.innerHTML = recordsHtml;
            })
            .catch(error => console.error(error));

        // Delete record
        function deleteRecord(id) {
            fetch('../backend/الزوار.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('تم حذف البيانات بنجاح');
                    location.reload();
                } else {
                    alert('حدث خطأ أثناء حذف البيانات');
                }
            })
            .catch(error => console.error(error));
        }
    </script>
</body>
</html>

**backend/الزوار.php**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get records
$query = "SELECT * FROM الزوار";
$result = $conn->query($query);

// Fetch records
$records = array();
while ($row = $result->fetch_assoc()) {
    $records[] = $row;
}

// Output records
echo json_encode($records);

// Close connection
$conn->close();
?>

Note: This is a basic example and you should adjust it according to your needs. Also, make sure to replace the placeholders with your actual database credentials and table name.