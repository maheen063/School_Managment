<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management System - Login</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f0f2f5; }
        .login-container { background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 300px; }
        h1 { text-align: center; color: #333; }
        label { display: block; margin-top: 1rem; }
        input { width: 100%; padding: 0.5rem; margin-top: 0.5rem; border: 1px solid #ccc; border-radius: 4px; }
        button { width: 100%; padding: 0.75rem; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; margin-top: 1rem; }
        .message { color: green; text-align: center; margin-top: 1rem; }
        .error { color: red; text-align: center; margin-top: 1rem; }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Login</h1>
        @if(session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif
        <form action="/login" method="POST">
            @csrf
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required oninput="checkAccountType(this.value)">

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Log In</button>
        </form>
        <p class="message" id="account-message"></p>
    </div>

    <script>
        function checkAccountType(email) {
            const messageElement = document.getElementById('account-message');
            // This is the "HTML side verification" using if-else statements as requested.
            // It's client-side and only for display, not security.
            if (email === 'student@school.com') {
                messageElement.textContent = 'You are logging in as a Student.';
                messageElement.style.color = 'green';
            } else if (email === 'teacher@school.com') {
                messageElement.textContent = 'You are logging in as a Teacher.';
                messageElement.style.color = 'green';
            } else if (email === 'management@school.com') {
                messageElement.textContent = 'You are logging in as Management.';
                messageElement.style.color = 'green';
            } else {
                messageElement.textContent = 'Default account. Please use one of the demo accounts.';
                messageElement.style.color = 'red';
            }
        }
    </script>
</body>
</html>