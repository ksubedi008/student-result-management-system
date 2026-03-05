<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])=="") {   
    header("Location: index.php"); 
} else {
    if(isset($_POST['Update'])) {
        $sid=intval($_GET['subjectid']);
        $subjectname=$_POST['subjectname'];
        $subjectcode=$_POST['subjectcode']; 
        $sql="update tblsubjects set SubjectName=:subjectname,SubjectCode=:subjectcode where id=:sid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':subjectname',$subjectname,PDO::PARAM_STR);
        $query->bindParam(':subjectcode',$subjectcode,PDO::PARAM_STR);
        $query->bindParam(':sid',$sid,PDO::PARAM_STR);
        $query->execute();
        $msg="Subject Info updated successfully";
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SRMS | Update Subject</title>
        
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
        
        <style>
            :root {
                --bg-dark: #0f172a;
                --surface: #1e293b;
                --accent: #38bdf8;
                --text-main: #f8fafc;
                --text-muted: #94a3b8;
                --border-subtle: rgba(255,255,255,0.05);
            }

            body {
                font-family: 'Outfit', sans-serif;
                background-color: var(--bg-dark);
                color: var(--text-muted);
            }

            .main-content { margin-left: 260px; padding: 40px; min-height: 100vh; }
            @media (max-width: 768px) { .main-content { margin-left: 0; padding: 20px; } }

            .card-modern {
                background: var(--surface);
                border-radius: 20px;
                padding: 35px;
                border: 1px solid var(--border-subtle);
                max-width: 600px;
                margin: 0 auto;
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            }

            .form-label {
                color: var(--accent);
                font-weight: 500;
                font-size: 0.8rem;
                text-transform: uppercase;
                letter-spacing: 1px;
                margin-bottom: 10px;
            }

            .form-control {
                background-color: rgba(15, 23, 42, 0.5);
                border: 1px solid var(--border-subtle);
                color: var(--text-main);
                padding: 14px;
                border-radius: 12px;
                transition: all 0.3s ease;
            }

            .form-control:focus {
                background-color: rgba(15, 23, 42, 0.8);
                border-color: var(--accent);
                color: white;
                box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.1);
            }

            .btn-update {
                background: linear-gradient(135deg, #38bdf8 0%, #0ea5e9 100%);
                color: #0f172a;
                font-weight: 700;
                padding: 14px;
                border-radius: 12px;
                border: none;
                width: 100%;
                margin-top: 20px;
                text-transform: uppercase;
                letter-spacing: 1px;
            }

            .btn-update:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 15px -3px rgba(56, 189, 248, 0.4);
                color: #0f172a;
            }
        </style>
    </head>
    <body>
        <?php include('includes/leftbar.php');?> 
        <?php include('includes/topbar.php');?> 

        <div class="main-content">
            <div class="mb-5 text-center">
                <h2 class="text-white fw-bold">Update Subject Details</h2>
                <p>Modify the name or identification code for this subject.</p>
            </div>

            <?php if($msg){ ?>
                <div class="alert alert-success border-0 shadow-lg mb-4 max-width-600 mx-auto" style="max-width:600px;">
                    <i class="bi bi-check2-all me-2"></i> <?php echo htmlentities($msg); ?>
                </div>
            <?php } ?>

            <div class="card-modern">
                <form method="post">
                    <?php
                    $sid=intval($_GET['subjectid']);
                    $sql = "SELECT * from tblsubjects where id=:sid";
                    $query = $dbh->prepare($sql);
                    $query->bindParam(':sid',$sid,PDO::PARAM_STR);
                    $query->execute();
                    $results=$query->fetchAll(PDO::FETCH_OBJ);
                    if($query->rowCount() > 0) {
                        foreach($results as $result) { ?>
                        
                        <div class="mb-4">
                            <label class="form-label">Subject Name</label>
                            <input type="text" name="subjectname" value="<?php echo htmlentities($result->SubjectName);?>" class="form-control" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Subject Code</label>
                            <input type="text" name="subjectcode" value="<?php echo htmlentities($result->SubjectCode);?>" class="form-control" required>
                        </div>

                    <?php } } ?>

                    <button type="submit" name="Update" class="btn btn-update">
                        Confirm Changes
                    </button>
                    
                    <div class="text-center mt-4">
                        <a href="manage-subjects.php" class="text-accent text-decoration-none small">
                            <i class="bi bi-arrow-left me-1"></i> Back to Subject List
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
<?php } ?>