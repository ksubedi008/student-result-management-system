<?php
session_start();
error_reporting(0);
include('includes/config.php');
if($_SESSION['alogin']!=''){
    $_SESSION['alogin']='';
}
if(isset($_POST['login']))
{
    $uname=$_POST['username'];
    $password=md5($_POST['password']);
    $sql ="SELECT UserName,Password FROM admin WHERE UserName=:uname and Password=:password";
    $query= $dbh -> prepare($sql);
    $query-> bindParam(':uname', $uname, PDO::PARAM_STR);
    $query-> bindParam(':password', $password, PDO::PARAM_STR);
    $query-> execute();
    $results=$query->fetchAll(PDO::FETCH_OBJ);
    if($query->rowCount() > 0)
    {
        $_SESSION['alogin']=$_POST['username'];
        echo "<script type='text/javascript'> document.location = 'dashboard.php'; </script>";
    } else {
        echo "<script>alert('Invalid Details');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SRMS | Admin Portal</title>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
        
        <style>
            :root {
                --bg-dark: #0f172a;
                --surface: #1e293b;
                --accent: #0ea5e9;
                --text-main: #f8fafc;
                --text-muted: #94a3b8;
            }

            body {
                font-family: 'Outfit', sans-serif;
                background: radial-gradient(circle at top left, #1e3a8a 0%, var(--bg-dark) 40%);
                color: var(--text-main);
                height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0;
            }

            @keyframes slideUp {
                0% { opacity: 0; transform: translateY(20px); }
                100% { opacity: 1; transform: translateY(0); }
            }

            .login-container {
                width: 100%;
                max-width: 420px;
                padding: 15px;
                animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }

            .login-card {
                background: var(--surface);
                border-radius: 20px;
                border: 1px solid rgba(255,255,255,0.05);
                box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
                padding: 40px 30px;
            }

            .brand-title {
                font-weight: 800;
                font-size: 2rem;
                margin-bottom: 5px;
                text-align: center;
            }
            .brand-title span { color: var(--accent); }
            
            .subtitle {
                color: var(--text-muted);
                text-align: center;
                margin-bottom: 30px;
                font-size: 0.95rem;
            }

            .form-control {
                background: rgba(0,0,0,0.2);
                border: 1px solid rgba(255,255,255,0.1);
                color: var(--text-main);
                padding: 14px 18px;
                border-radius: 12px;
                transition: all 0.3s ease;
            }
            
            .form-control:focus {
                background: rgba(0,0,0,0.3);
                border-color: var(--accent);
                box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1);
                color: var(--text-main);
            }

            .form-control::placeholder { color: #64748b; }

            .btn-login {
                background: var(--accent);
                color: #fff;
                border-radius: 12px;
                padding: 14px;
                font-weight: 600;
                width: 100%;
                border: none;
                transition: all 0.3s ease;
                margin-top: 10px;
            }

            .btn-login:hover {
                background: #0284c7;
                transform: translateY(-2px);
                box-shadow: 0 10px 20px -10px rgba(14, 165, 233, 0.5);
            }

            .back-home {
                display: block;
                text-align: center;
                margin-top: 25px;
                color: var(--text-muted);
                text-decoration: none;
                font-size: 0.9rem;
                transition: color 0.3s ease;
            }
            
            .back-home:hover { color: var(--accent); }
            .input-group-text {
                background: rgba(0,0,0,0.2);
                border: 1px solid rgba(255,255,255,0.1);
                border-right: none;
                color: var(--text-muted);
                border-radius: 12px 0 0 12px;
            }
            .form-control.with-icon { border-left: none; }
        </style>
    </head>
    <body>

        <div class="login-container">
            <div class="login-card">
                <div class="brand-title">SRMS<span>.</span></div>
                <div class="subtitle">Secure Admin Access</div>

                <form method="post">
                    <div class="mb-4">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" name="username" class="form-control with-icon" placeholder="Username" required autocomplete="off">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                            <input type="password" name="password" class="form-control with-icon" placeholder="Password" required>
                        </div>
                    </div>
                    
                    <button type="submit" name="login" class="btn-login">
                        Sign In <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </form>

                <a href="index.php" class="back-home"><i class="bi bi-arrow-left me-1"></i> Back to Homepage</a>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>