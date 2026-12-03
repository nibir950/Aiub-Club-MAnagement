
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Login - AIUB Club Management</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>

    <header class="navbar">
        <div class="logo-area">
            <img src="logo.webp" alt="AIUB Logo">
            <div>
                <h3>AIUB Club Management</h3>
                <p>American International University-Bangladesh</p>
            </div>
        </div>

       
    </header>

    <main class="container">

        <div class="box">

            <h2>Welcome back</h2>
            <p class="description">
                Sign in with your university account to stay connected
                with your campus community.
            </p>

            <form action="#" method="POST" id="loginForm">

                <label for="email">University email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="student-Id@aiub.edu"
                    required
                >

                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >

                <div class="forgot-password">
                    <a href="forgot-password.html">Forgot password?</a>
                </div>

                <button type="submit">Login</button>

            </form>

            <div class="role-info">
                Your assigned account role determines your dashboard.
                No role selection is required.
            </div>

        </div>

        <p class="help-text">
            Need help with your account?
            Contact clubs@aiub.edu
        </p>

    </main>

    <footer>
        © 2026 AIUB Club Management - Office of Student Affairs
    </footer>
    <script src="login.js"></script>

</body>
</html>
