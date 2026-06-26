**edit_المنشورات.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get record ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/المنشورات.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Check if record exists
if (empty($data)) {
    echo 'Error: Record not found.';
    exit;
}

// Set page title and mod slug
$page_title = 'تعديل المنشورات';
$mod_slug = 'المنشورات';

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h2 class="text-slate-900 font-bold text-lg mb-4"><?= $page_title ?></h2>
        <form id="edit-form" class="space-y-4">
            <div>
                <label for="title" class="text-slate-900 font-bold">عنوان المنشور:</label>
                <input type="text" id="title" name="title" class="w-full p-2 pl-10 text-slate-900 border border-slate-300 rounded-md focus:outline-none focus:border-indigo-500" value="<?= $data['title'] ?>">
            </div>
            <div>
                <label for="content" class="text-slate-900 font-bold">محتوى المنشور:</label>
                <textarea id="content" name="content" class="w-full p-2 pl-10 text-slate-900 border border-slate-300 rounded-md focus:outline-none focus:border-indigo-500"><?= $data['content'] ?></textarea>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md">حفظ التعديلات</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/المنشورات.php',
                    data: formData,
                    success: function(response) {
                        if (response === 'success') {
                            window.location.href = 'list_<?= $mod_slug ?>.php';
                        } else {
                            alert('Error: ' + response);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/المنشورات.php**

<?php
// Check if record ID is set
if (!isset($_GET['id'])) {
    echo 'Error: Record ID not set.';
    exit;
}

// Get record ID
$id = $_GET['id'];

// Check if record exists
$record = get_record($id);
if (empty($record)) {
    echo 'Error: Record not found.';
    exit;
}

// Update record
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'PUT') {
    parse_str(file_get_contents('php://input'), $data);
    update_record($id, $data);
    echo 'success';
    exit;
}

// Function to get record
function get_record($id) {
    // Database query to get record
    // Replace with your actual database query
    $record = array(
        'title' => 'عنوان المنشور',
        'content' => 'محتوى المنشور'
    );
    return $record;
}

// Function to update record
function update_record($id, $data) {
    // Database query to update record
    // Replace with your actual database query
    echo 'Record updated successfully.';
}
?>