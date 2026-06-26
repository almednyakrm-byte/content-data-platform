**create_محتويات.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Check if form is submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $content = trim($_POST['content']);

    // Check for empty fields
    if (empty($title) || empty($description) || empty($content)) {
        $error = 'Please fill in all fields';
    } else {
        // Insert data into database
        $sql = "INSERT INTO محتويات (title, description, content) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('sss', $title, $description, $content);
        $stmt->execute();
        $stmt->close();

        // Redirect to list page
        header('Location: list_محتويات.php');
        exit;
    }
}

// Include header
require_once '../includes/header.php';

// Include form
?>

<div class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-2xl font-bold text-slate-900 mb-4">Create New محتويات</h1>
    <form id="create-form" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        <div class="mb-4">
            <label for="title" class="block text-sm font-bold text-slate-900 mb-2">Title</label>
            <input type="text" id="title" name="title" class="appearance-none block w-full bg-gray-100 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required>
        </div>
        <div class="mb-4">
            <label for="description" class="block text-sm font-bold text-slate-900 mb-2">Description</label>
            <textarea id="description" name="description" class="appearance-none block w-full bg-gray-100 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required></textarea>
        </div>
        <div class="mb-4">
            <label for="content" class="block text-sm font-bold text-slate-900 mb-2">Content</label>
            <textarea id="content" name="content" class="appearance-none block w-full bg-gray-100 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" required></textarea>
        </div>
        <button type="submit" id="submit-btn" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Create</button>
    </form>
</div>

<?php
// Include footer
require_once '../includes/footer.php';
?>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/محتويات.php',
                data: formData,
                success: function(response) {
                    if (response === 'success') {
                        window.location.href = 'list_محتويات.php';
                    } else {
                        alert('Error creating new محتويات');
                    }
                },
                error: function(xhr, status, error) {
                    alert('Error creating new محتويات');
                }
            });
        });
    });
</script>

**Note:** This code assumes you have jQuery and a database connection set up. You'll need to modify the database connection and form validation to suit your specific needs. Additionally, this code uses a basic AJAX request to submit the form data. You may want to consider using a more robust AJAX library or framework for production use.