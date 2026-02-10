

<!-- ================= REGISTER PAGE ================= -->
<?php /* register.php (UI only) */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register · CozyShare</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            background: linear-gradient(135deg, #FFF7ED, #FFE3C4);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: "Segoe UI", sans-serif;
            color: #4A3B2A;
        }
        .card {
            background: white;
            padding: 40px;
            border-radius: 24px;
            width: 100%;
            max-width: 460px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        }
        h1 {
            text-align: center;
            margin-bottom: 24px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
        }
        input {
            width: 95%;
            padding: 12px 14px;
            margin-bottom: 16px;
            border-radius: 12px;
            border: 1px solid #E0E0E0;
            font-size: 15px;
        }
        button {
            width: 100%;
            padding: 14px;
            background-color: #FFB366;
            color: #4A3B2A;
            border: none;
            border-radius: 30px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #E6953B;
        }
        .alt {
            margin-top: 18px;
            text-align: center;
            font-size: 14px;
        }
        .alt a {
            color: #4DB6AC;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Create your account</h1>
        <form>
            <label>Display Name</label>
            <input type="text" placeholder="Your name">

            <label>Email</label>
            <input type="email" placeholder="you@example.com">

            <label>Password</label>
            <input type="password" placeholder="••••••••">

            <label>Confirm Password</label>
            <input type="password" placeholder="••••••••">

            <button type="submit">Register</button>
        </form>
        <div class="alt">
            Already have an account? <a href="login.php">Log in</a>
        </div>
    </div>
</body>
</html>
