<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])=="") {   
    header("Location: index.php"); 
} else {
    if(isset($_POST['submit'])) {
        $password=md5($_POST['password']);
        $newpassword=md5($_POST['newpassword']);
        $username=$_SESSION['alogin'];
        $sql ="SELECT Password FROM admin WHERE UserName=:username and Password=:password";
        $query= $dbh -> prepare($sql);
        $query-> bindParam(':username', $username, PDO::PARAM_STR);
        $query-> bindParam(':password', $password, PDO::PARAM_STR);
        $query-> execute();
        $results = $query -> fetchAll(PDO::FETCH_OBJ);
        if($query -> rowCount() > 0) {
            $con="update admin set Password=:newpassword where UserName=:username";
            $chngpwd1 = $dbh->prepare($con);
            $chngpwd1-> bindParam(':username', $username, PDO::PARAM_STR);
            $chngpwd1-> bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
            $chngpwd1->execute();
            $msg="Your Password succesfully changed";
        } else {
            $error="Your current password is wrong";    
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SRMS | Change Password</title>
        
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
        
        <style>
            :root {
                --bg-dark: #0f172a;
                --surface: #1e293b;
                --accent: #0ea5e9;
                --text-main: #f8fafc;
                --text-muted: #94a3b8;
                --border-subtle: rgba(255,255,255,0.05);
            }

            body {
                font-family: 'Outfit', sans-serif;
                background-color: var(--bg-dark);
                color: var(--text-muted);
                margin: 0;
            }

            .main-content {
                margin-left: 260px; 
                padding: 40px;
                transition: margin-left 0.3s ease;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            @media (max-width: 768px) {
                .main-content { margin-left: 0; padding: 20px; }
            }

            .page-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 30px;
            }
            .page-title { font-weight: 700; color: var(--text-main); margin: 0; font-size: 1.5rem; }
            .breadcrumb { background: transparent; padding: 0; margin: 0; font-size: 0.85rem;}
            .breadcrumb a { color: var(--accent); text-decoration: none; }
            .breadcrumb-item.active { color: var(--text-muted); }
            .breadcrumb-item+.breadcrumb-item::before { color: #475569; }

            .form-card {
                background: var(--surface);
                border-radius: 12px;
                padding: 40px;
                border: 1px solid var(--border-subtle);
                box-shadow: 0 10px 30px -10px rgba(0,0,0,0.5);
                flex-grow: 1;
            }

            .form-label {
                color: var(--text-main);
                font-weight: 500;
                margin-bottom: 8px;
            }

            .form-control {
                background-color: rgba(0,0,0,0.2);
                border: 1px solid var(--border-subtle);
                color: var(--text-main);
                border-radius: 8px;
                padding: 12px 15px;
                transition: all 0.3s ease;
            }

            .form-control:focus {
                background-color: rgba(0,0,0,0.3);
                border-color: var(--accent);
                color: var(--text-main);
                box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1);
            }

            .btn-submit {
                background-color: var(--accent);
                color: #fff;
                border: none;
                font-weight: 600;
                border-radius: 8px;
                padding: 12px 28px;
                transition: all 0.3s ease;
                display: inline-flex;
                align-items: center;
                gap: 8px;
            }

            .btn-submit:hover {
                background-color: #0284c7;
                transform: translateY(-2px);
                box-shadow: 0 10px 20px -10px rgba(14, 165, 233, 0.5);
                color: white;
            }
        </style>
    </head>
    <body>

        <?php include('includes/leftbar.php');?> 
        <?php include('includes/topbar.php');?> 

        <div class="main-content">
            
            <div class="page-header">
                <h2 class="page-title">Security Settings</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                        <li class="breadcrumb-item">Settings</li>
                        <li class="breadcrumb-item active" aria-current="page">Change Password</li>
                    </ol>
                </nav>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-6"> <?php if($msg){ ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-shield-check me-2"></i><strong>Success!</strong> <?php echo htmlentities($msg); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php } else if($error){ ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-shield-exclamation me-2"></i><strong>Error!</strong> <?php echo htmlentities($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php } ?>

                    <div class="form-card">
                        <div class="mb-4 border-bottom border-secondary pb-3">
                            <h5 class="text-white mb-1"><i class="bi bi-lock me-2 text-info"></i> Update Admin Password</h5>
                            <p class="text-muted small mb-0">Ensure your new password is strong and memorable.</p>
                        </div>

                        <form name="chngpwd" method="post" onSubmit="return valid();">
                            
                            <div class="mb-4">
                                <label for="password" class="form-label">Current Password</label>
                                <input type="password" name="password" class="form-control" id="password" required="required">
                            </div>
                            
                            <div class="mb-4">
                                <label for="newpassword" class="form-label">New Password</label>
                                <input type="password" name="newpassword" class="form-control" id="newpassword" required="required">
                            </div>
                            
                            <div class="mb-4">
                                <label for="confirmpassword" class="form-label">Confirm New Password</label>
                                <input type="password" name="confirmpassword" class="form-control" id="confirmpassword" required="required">
                            </div>

                            <div class="text-end mt-4 pt-3 border-top border-secondary">
                                <button type="submit" name="submit" class="btn btn-submit">
                                    <i class="bi bi-key"></i> Save Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <?php include('includes/footer.php');?> 

        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
        
        <script type="text/javascript">
            function valid() {
                if(document.chngpwd.newpassword.value != document.chngpwd.confirmpassword.value) {
                    alert("New Password and Confirm Password fields do not match!");
                    document.chngpwd.confirmpassword.focus();
                    return false;
                }
                return true;
            }
        </script>
    </body>
</html>
<?php } ?>