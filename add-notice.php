<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==""){  
    header("Location: index.php");
} else {
    if(isset($_POST['submit'])) {
        $ntitle=$_POST['noticetitle'];
        $ndetails=$_POST['noticedetails']; 
        $sql="INSERT INTO tblnotice(noticeTitle,noticeDetails) VALUES(:ntitle,:ndetails)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':ntitle',$ntitle,PDO::PARAM_STR);
        $query->bindParam(':ndetails',$ndetails,PDO::PARAM_STR);
        $query->execute();
        $lastInsertId = $dbh->lastInsertId();
        if($lastInsertId) {
            echo '<script>alert("Notice added succesfully")</script>';
            echo "<script>window.location.href ='manage-notices.php'</script>";
        } else {
            echo '<script>alert("Something went wrong. Please try again.")</script>';
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SRMS | Add Notice</title>
        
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

            /* Header */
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

            /* Form Card */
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

            .form-control::placeholder {
                color: #64748b;
            }

            .btn-submit {
                background-color: var(--accent);
                color: #fff;
                border: none;
                font-weight: 600;
                border-radius: 8px;
                padding: 12px 24px;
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
                <h2 class="page-title">Create Notice</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                        <li class="breadcrumb-item">Notices</li>
                        <li class="breadcrumb-item active" aria-current="page">Add Notice</li>
                    </ol>
                </nav>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="form-card">
                        <div class="mb-4">
                            <h5 class="text-white mb-1"><i class="bi bi-megaphone me-2 text-info"></i> Broadcast a Message</h5>
                            <p class="text-muted small">This notice will be visible to all students on the main portal.</p>
                        </div>

                        <form method="post">
                            <div class="mb-4">
                                <label for="noticetitle" class="form-label">Notice Title</label>
                                <input type="text" name="noticetitle" class="form-control" id="noticetitle" required="required" placeholder="e.g. End of Semester Exams Schedule">
                            </div>
                            
                            <div class="mb-4">
                                <label for="noticedetails" class="form-label">Notice Details</label>
                                <textarea class="form-control" name="noticedetails" id="noticedetails" required rows="6" placeholder="Type the full announcement here..."></textarea>
                            </div>

                            <div class="text-end mt-5">
                                <button type="submit" name="submit" class="btn btn-submit">
                                    Publish Notice <i class="bi bi-send"></i>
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
    </body>
</html>
<?php } ?>