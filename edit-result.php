<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])=="") {   
    header("Location: index.php"); 
} else {
    $stid=intval($_GET['stid']);
    if(isset($_POST['submit'])) {
        $rowid=$_POST['id'];
        $marks=$_POST['marks']; 

        foreach($_POST['id'] as $count => $id){
            $mrks=$marks[$count];
            $iid=$rowid[$count];
            
            // Cleaned up the nested loop that was here before
            $sql="update tblresult set marks=:mrks where id=:iid ";
            $query = $dbh->prepare($sql);
            $query->bindParam(':mrks',$mrks,PDO::PARAM_STR);
            $query->bindParam(':iid',$iid,PDO::PARAM_STR);
            $query->execute();
        }
        $msg="Result info updated successfully";
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SRMS | Edit Student Result</title>
        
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
                margin-bottom: 30px;
                border-bottom: 1px solid var(--border-subtle);
                padding-bottom: 20px;
            }

            .student-info-card {
                background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
                border-radius: 12px;
                padding: 20px;
                margin-bottom: 30px;
                border: 1px solid var(--accent);
                display: flex;
                gap: 40px;
            }

            .info-item label {
                display: block;
                font-size: 0.75rem;
                text-transform: uppercase;
                letter-spacing: 1px;
                color: var(--accent);
                margin-bottom: 4px;
            }

            .info-item span {
                color: var(--text-main);
                font-weight: 600;
                font-size: 1.1rem;
            }

            .marks-card {
                background: var(--surface);
                border-radius: 16px;
                padding: 30px;
                border: 1px solid var(--border-subtle);
            }

            .subject-row {
                padding: 15px;
                border-bottom: 1px solid var(--border-subtle);
                transition: background 0.2s;
            }

            .subject-row:hover {
                background: rgba(255,255,255,0.02);
            }

            .form-control {
                background-color: rgba(15, 23, 42, 0.5);
                border: 1px solid var(--border-subtle);
                color: var(--text-main);
                text-align: center;
                font-weight: bold;
            }

            .form-control:focus {
                border-color: var(--accent);
                box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
            }

            .btn-update {
                background-color: var(--accent);
                color: #0f172a;
                font-weight: 700;
                padding: 12px 40px;
                border-radius: 8px;
                border: none;
            }
        </style>
    </head>
    <body>

        <?php include('includes/leftbar.php');?> 
        <?php include('includes/topbar.php');?> 

        <div class="main-content">
            <div class="page-header">
                <h2 class="text-white fw-bold">Update Result Info</h2>
                <p class="mb-0">Modify marks for individual subjects below.</p>
            </div>

            <?php if($msg){ ?>
                <div class="alert alert-success border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <?php echo htmlentities($msg); ?>
                </div>
            <?php } ?>

            <?php 
            $ret = "SELECT tblstudents.StudentName,tblclasses.ClassName,tblclasses.Section from tblresult join tblstudents on tblresult.StudentId=tblstudents.StudentId join tblclasses on tblclasses.id=tblstudents.ClassId where tblstudents.StudentId=:stid limit 1";
            $stmt = $dbh->prepare($ret);
            $stmt->bindParam(':stid',$stid,PDO::PARAM_STR);
            $stmt->execute();
            $result=$stmt->fetchAll(PDO::FETCH_OBJ);
            if($stmt->rowCount() > 0) {
                foreach($result as $row) { ?>
                <div class="student-info-card">
                    <div class="info-item">
                        <label>Student Name</label>
                        <span><?php echo htmlentities($row->StudentName);?></span>
                    </div>
                    <div class="info-item">
                        <label>Class & Section</label>
                        <span><?php echo htmlentities($row->ClassName);?> (<?php echo htmlentities($row->Section);?>)</span>
                    </div>
                </div>
            <?php } } ?>

            <div class="marks-card">
                <form method="post">
                    <div class="row mb-3 pb-2 border-bottom border-secondary opacity-50">
                        <div class="col-md-8 text-uppercase small fw-bold">Subject Name</div>
                        <div class="col-md-4 text-uppercase small fw-bold text-center">Marks Obtained</div>
                    </div>

                    <?php 
                    $sql = "SELECT tblsubjects.SubjectName,tblresult.marks,tblresult.id as resultid from tblresult join tblsubjects on tblsubjects.id=tblresult.SubjectId where tblresult.StudentId=:stid ";
                    $query = $dbh->prepare($sql);
                    $query->bindParam(':stid',$stid,PDO::PARAM_STR);
                    $query->execute();
                    $results=$query->fetchAll(PDO::FETCH_OBJ);
                    if($query->rowCount() > 0) {
                        foreach($results as $res) { ?>
                        <div class="row subject-row align-items-center">
                            <div class="col-md-8">
                                <span class="text-white fw-medium"><?php echo htmlentities($res->SubjectName)?></span>
                            </div>
                            <div class="col-md-4">
                                <input type="hidden" name="id[]" value="<?php echo htmlentities($res->resultid)?>">
                                <input type="number" name="marks[]" class="form-control form-control-sm" value="<?php echo htmlentities($res->marks)?>" max="100" required>
                            </div>
                        </div>
                    <?php } } ?>

                    <div class="text-end mt-5">
                        <button type="submit" name="submit" class="btn btn-update">
                            <i class="bi bi-arrow-repeat me-2"></i> Update Marks
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
<?php } ?>