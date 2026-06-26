**edit_محتويات.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Fetch existing record details
$record = json_decode(file_get_contents('../backend/محتويات.php?id=' . $id), true);

// Check if record exists
if (empty($record)) {
    echo 'Record not found';
    exit;
}

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل محتوى</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h1 class="text-slate-900 font-bold text-lg mb-4">تعديل محتوى</h1>
        <form id="edit-form" class="space-y-4">
            <div>
                <label for="title" class="text-slate-900 font-bold">العنوان:</label>
                <input type="text" id="title" name="title" class="w-full p-2 text-slate-900 border border-slate-300 rounded-md" value="<?php echo $record['title']; ?>">
            </div>
            <div>
                <label for="content" class="text-slate-900 font-bold">المحتوى:</label>
                <textarea id="content" name="content" class="w-full p-2 text-slate-900 border border-slate-300 rounded-md" rows="5"><?php echo $record['content']; ?></textarea>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-md">حفظ</button>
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
                    url: '../backend/محتويات.php',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'list_محتويات.php';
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


**محتويات.php (backend)**

<?php
// Check if id is set
if (!isset($_GET['id'])) {
    echo json_encode(array('error' => 'ID not set'));
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Fetch existing record details
$record = array();
// Your database query to fetch record details
// ...

// Output record details as JSON
echo json_encode($record);