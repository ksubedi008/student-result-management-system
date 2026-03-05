<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])=="") {   
    header("Location: index.php"); 
} else {
    if(isset($_POST['update'])) {
        $classname=$_POST['classname'];
        $classnamenumeric=$_POST['classnamenumeric']; 
        $section=$_POST['section'];
        $cid=intval($_GET['classid']);
        $sql="update tblclasses set ClassName=:classname,ClassNameNumeric=:classnamenumeric,Section=:section where id=:cid ";
        $query = $dbh->prepare($sql);
        $query->bindParam(':classname',$classname,PDO::PARAM_STR);
        $query->bindParam(':classnamenumeric',$classnamenumeric,PDO::PARAM_STR);
        $query->bindParam(':section',$section,PDO::PARAM_STR);
        $query->bindParam(':cid',$cid,PDO::PARAM_STR);
        $query->execute();
        $msg="Data has been updated successfully";
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SRMS | Update Class</title>
        
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
        
        <style>
            :root {
                --bg-dark: #0f172a;
                --surface: #1e293b;
                --accent: #38bdf8;
                --success-glow: rgba(34, 197, 94, 0.2);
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
                min-height: 100vh;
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
            
            .form-card {
                background: var(--surface);
                border-radius: 16px;
                padding: 40px;
                border: 1px solid var(--border-subtle);
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
            }

            .form-label { color: var(--text-main); font-weight: 500; margin-bottom: 8px; }

            .form-control {
                background-color: rgba(15, 23, 42, 0.5);
                border: 1px solid var(--border-subtle);
                color: var(--text-main);
                border-radius: 10px;
                padding: 12px 15px;
            }

            .form-control:focus {
                background-color: rgba(15, 23, 42, 0.8);
                border-color: var(--accent);
                color: var(--text-main);
                box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.1);
            }

            .btn-update {
                background-color: #10b981;
                color: #fff;
                border: none;
                font-weight: 600;
                border-radius: 10px;
                padding: 12px 30px;
                transition: all 0.3s ease;
            }

            .btn-update:hover {
                background-color: #059669;
                transform: translateY(-2px);
                box-shadow: 0 10px 15px -3px var(--success-glow);
                color: white;
            }

            .breadcrumb a { color: var(--accent); text-decoration: none; }
        </style>
    </head>
    <body>

        <?php include('includes/leftbar.php');?> 
        <?php include('includes/topbar.php');?> 

        <div class="main-content">
            
            <div class="page-header">
                <h2 class="page-title">Update Student Class</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="manage-classes.php">Classes</a></li>
                        <li class="breadcrumb-item active text-muted" aria-current="page">Update Class</li>
                    </ol>
                </nav>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-7">
                    
                    <?php if($msg){ ?>
                        <div class="alert alert-success border-0 shadow-sm mb-4" role="alert" style="background: #064e3b; color: #6ee7b7;">
                            <i class="bi bi-check2-all me-2"></i> <?php echo htmlentities($msg); ?>
                        </div>
                    <?php } ?>

                    <div class="form-card">
                        <form method="post">
                            <?php 
                            $cid=intval($_GET['classid']);
                            $sql = "SELECT * from tblclasses where id=:cid";
                            $query = $dbh->prepare($sql);
                            $query->bindParam(':cid',$cid,PDO::PARAM_STR);
                            $query->execute();
                            $results=$query->fetchAll(PDO::FETCH_OBJ);
                            if($query->rowCount() > 0) {
                                foreach($results as $result) { ?>

                                <div class="mb-4">
                                    <label class="form-label">Class Name</label>
                                    <input type="text" name="classname" value="<?php echo htmlentities($result->ClassName);?>" required class="form-control">
                                    <small class="text-muted">e.g. Third, Fourth, etc.</small>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Class Name in Numeric</label>
                                    <input type="number" name="classnamenumeric" value="<?php echo htmlentities($result->ClassNameNumeric);?>" required class="form-control">
                                    <small class="text-muted">e.g. 3, 4, 10</small>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Section</label>
                                    <input type="text" name="section" value="<?php echo htmlentities($result->Section);?>" required class="form-control">
                                    <small class="text-muted">e.g. A, B, C</small>
                                </div>

                            <?php } } ?>

                            <div class="d-grid mt-5">
                                <button type="submit" name="update" class="btn btn-update">
                                    <i class="bi bi-save me-2"></i> Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
<?php } ?>