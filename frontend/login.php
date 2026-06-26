<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #2f4f7f, #2f4f7f);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s linear;
        }
        
        .glassmorphic {
            background: linear-gradient(to bottom, #2f4f7f, #2f4f7f);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s linear;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
        }
        
        .glassmorphic::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, #2f4f7f, #2f4f7f);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s linear;
            filter: blur(10px);
        }
        
        .glassmorphic::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, #2f4f7f, #2f4f7f);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s linear;
            filter: blur(10px);
            z-index: -1;
        }
        
        .form-control {
            background-color: transparent;
            border: none;
            border-bottom: 1px solid #ccc;
            padding: 10px;
            width: 100%;
        }
        
        .form-control:focus {
            outline: none;
            border-bottom-color: #aaa;
        }
        
        .btn {
            background-color: #2f4f7f;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .btn:hover {
            background-color: #3b5998;
        }
    </style>
</head>
<body>
    <div class="glassmorphic mx-auto p-10 mt-20 w-96">
        <h1 class="text-3xl text-center text-slate-900 mb-5">Login</h1>
        <form id="login-form">
            <div class="form-group mb-4">
                <input type="text" id="username" name="username" class="form-control" placeholder="Username" pattern="[A-Za-z\u0600-\u06FF0-9\s]+">
                <small id="username-error" class="text-red-500"></small>
            </div>
            <div class="form-group mb-4">
                <input type="password" id="password" name="password" class="form-control" placeholder="Password">
                <small id="password-error" class="text-red-500"></small>
            </div>
            <button type="submit" class="btn w-full">Login</button>
            <p class="text-center mt-5">Don't have an account? <a href="register.php" class="text-indigo-500">Register</a></p>
        </form>
    </div>

    <script>
        const form = document.getElementById('login-form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const response = await fetch('../backend/auth.php?action=login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ username, password })
            });
            const data = await response.json();
            if (data.success) {
                window.location.href = 'dashboard.php';
            } else {
                const errors = data.errors;
                Object.keys(errors).forEach(key => {
                    const errorElement = document.getElementById(`${key}-error`);
                    errorElement.textContent = errors[key];
                });
            }
        });
    </script>
</body>
</html>


This code uses Tailwind CSS to create a premium-looking login page with a glassmorphic layout, gradients, and a form for username and password. It also includes standard HTML input pattern validators to support Arabic and Latin characters. The form is submitted using AJAX with the Fetch API, and the response is handled dynamically. If the login is successful, the user is redirected to the dashboard page. If there are any errors, they are displayed below the corresponding input fields.