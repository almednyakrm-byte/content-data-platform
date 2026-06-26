**edit_المستخدمين.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get user ID from URL
$id = $_GET['id'];

// Fetch existing record details
$url = '../backend/المستخدمين.php?id=' . $id;
$response = json_decode(file_get_contents($url), true);

// Check if record exists
if (empty($response)) {
    echo 'Error: Record not found.';
    exit;
}

// Set page title and content
$page_title = 'تعديل المستخدم';
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-slate-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h1 class="text-2xl font-bold text-slate-900 mb-4"><?= $page_title ?></h1>
        <form id="edit-user-form">
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-slate-700">اسم المستخدم:</label>
                <input type="text" id="name" name="name" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-white border border-slate-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="<?= $response['name'] ?>">
            </div>
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-slate-700">البريد الإلكتروني:</label>
                <input type="email" id="email" name="email" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-white border border-slate-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" value="<?= $response['email'] ?>">
            </div>
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-slate-700">كلمة المرور:</label>
                <input type="password" id="password" name="password" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-white border border-slate-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-white bg-indigo-500 border border-transparent rounded-md hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">حفظ التغييرات</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-user-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/المستخدمين.php',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'list_المستخدمين.php';
                        } else {
                            alert('Error: ' + response.message);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/المستخدمين.php**

<?php
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get user ID from URL
$id = $_GET['id'];

// Fetch existing record details
$user = get_user_by_id($id);

// Check if record exists
if (empty($user)) {
    echo json_encode(array('success' => false, 'message' => 'Record not found.'));
    exit;
}

// Update record
if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['password'])) {
    update_user($id, $_POST['name'], $_POST['email'], $_POST['password']);
    echo json_encode(array('success' => true));
    exit;
}

// Output existing record details
echo json_encode($user);
exit;


**backend/functions.php**

<?php
function get_user_by_id($id) {
    // Database connection code here
    // ...
    // Return user data
}

function update_user($id, $name, $email, $password) {
    // Database connection code here
    // ...
    // Update user data
}
?>