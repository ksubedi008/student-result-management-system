<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])=="") {   
    header("Location: index.php"); 
} else {
    $stid=intval($_GET['stid']);

    if(isset($_POST['submit'])) {
        $studentname = $_POST['fullanme'];
        $roolid = $_POST['rollid']; 
        $studentemail = $_POST['emailid']; 
        $gender = $_POST['gender']; 
        $classid = $_POST['class']; // Now capturing the selected class ID
        $dob = $_POST['dob']; 
        $status = $_POST['status'];

        $sql="update tblstudents set StudentName=:studentname,RollId=:roolid,StudentEmail=:studentemail,Gender=:gender,ClassId=:classid,DOB=:dob,Status=:status where StudentId=:stid ";
        $query = $dbh->prepare($sql);
        $query->bindParam(':studentname',$studentname,PDO::PARAM_STR);
        $query->bindParam(':roolid',$roolid,PDO::PARAM_STR);
        $query->bindParam(':studentemail',$studentemail,PDO::PARAM_STR);
        $query->bindParam(':gender',$gender,PDO::PARAM_STR);
        $query->bindParam(':classid',$classid,PDO::PARAM_STR);
        $query->bindParam(':dob',$dob,PDO::PARAM_STR);
        $query->bindParam(':status',$status,PDO::PARAM_STR);
        $query->bindParam(':stid',$stid,PDO::PARAM_STR);
        $query->execute();

        $msg="Student info updated successfully";
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SRMS | Edit Student Profile</title>
        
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

            .profile-card {
                background: var(--surface);
                border-radius: 20px;
                padding: 40px;
                border: 1px solid var(--border-subtle);
                max-width: 900px;
                margin: 0 auto;
            }

            .form-label {
                color: var(--accent);
                font-weight: 500;
                font-size: 0.85rem;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }

            .form-control, .form-select {
                background-color: rgba(15, 23, 42, 0.5);
                border: 1px solid var(--border-subtle);
                color: var(--text-main);
                padding: 12px;
                border-radius: 10px;
            }

            .form-control:focus, .form-select:focus {
                background-color: rgba(15, 23, 42, 0.8);
                border-color: var(--accent);
                color: white;
                box-shadow: none;
            }

            /* Fixes the dropdown icon color for dark mode */
            .form-select {
                background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2338bdf8' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
            }

            .radio-group {
                background: rgba(15, 23, 42, 0.3);
                padding: 15px;
                border-radius: 10px;
                border: 1px solid var(--border-subtle);
            }

            .btn-save {
                background: var(--accent);
                color: #0f172a;
                font-weight: 700;
                padding: 12px 30px;
                border-radius: 12px;
                transition: transform 0.2s;
                border: none;
            }

            .btn-save:hover { transform: translateY(-2px); opacity: 0.9; cursor: pointer; }
        </style>
    </head>
    <body>
        <?php include('includes/leftbar.php');?> 
        <?php include('includes/topbar.php');?> 

        <div class="main-content">
            <div class="mb-4">
                <h2 class="text-white fw-bold">Edit Student Profile</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="dashboard.php" class="text-decoration-none text-accent">Home</a></li>
                        <li class="breadcrumb-item active text-muted">Edit Student</li>
                    </ol>
                </nav>
            </div>

            <?php if($msg){ ?>
                <div class="alert alert-success border-0 shadow-sm mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <?php echo htmlentities($msg); ?>
                </div>
            <?php } ?>

            <div class="profile-card">
                <form method="post">
                    <?php 
                    $sql = "SELECT tblstudents.*, tblclasses.ClassName, tblclasses.Section, tblclasses.id as cid from tblstudents join tblclasses on tblclasses.id=tblstudents.ClassId where tblstudents.StudentId=:stid";
                    $query = $dbh->prepare($sql);
                    $query->bindParam(':stid',$stid,PDO::PARAM_STR);
                    $query->execute();
                    $results=$query->fetchAll(PDO::FETCH_OBJ);
                    if($query->rowCount() > 0) {
                        foreach($results as $result) { ?>

                        <div class="row g-4">
                            <div class="col-md-8">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="fullanme" class="form-control" value="<?php echo htmlentities($result->StudentName)?>" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Roll ID</label>
                                <input type="text" name="rollid" class="form-control" value="<?php echo htmlentities($result->RollId)?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="emailid" class="form-control" value="<?php echo htmlentities($result->StudentEmail)?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Date of Birth</label>
                                <input type="date" name="dob" class="form-control" value="<?php echo htmlentities($result->DOB)?>" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Current Class</label>
                                <select name="class" class="form-select" required>
                                    <option value="<?php echo htmlentities($result->cid);?>">
                                        Current: <?php echo htmlentities($result->ClassName);?>(<?php echo htmlentities($result->Section);?>)
                                    </option>
                                    <?php 
                                    $sql2 = "SELECT * from tblclasses";
                                    $query2 = $dbh->prepare($sql2);
                                    $query2->execute();
                                    $classes=$query2->fetchAll(PDO::FETCH_OBJ);
                                    foreach($classes as $class) {
                                        // Skip the current class to avoid duplicates in dropdown
                                        if($class->id != $result->cid) {
                                            echo '<option value="'.htmlentities($class->id).'">'.htmlentities($class->ClassName).' ('.htmlentities($class->Section).')</option>';
                                        }
                                    } ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Registration Date</label>
                                <div class="p-2 text-white-50 small"><?php echo htmlentities($result->RegDate)?></div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Gender</label>
                                <div class="radio-group d-flex gap-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="gender" value="Male" <?php if($result->Gender=="Male") echo "checked";?>>
                                        <label class="form-check-label text-white">Male</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="gender" value="Female" <?php if($result->Gender=="Female") echo "checked";?>>
                                        <label class="form-check-label text-white">Female</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Account Status</label>
                                <div class="radio-group d-flex gap-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" value="1" <?php if($result->Status=="1") echo "checked";?>>
                                        <label class="form-check-label text-white">Active</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" value="0" <?php if($result->Status=="0") echo "checked";?>>
                                        <label class="form-check-label text-white">Blocked</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php } } ?>

                    <div class="text-center mt-5">
                        <hr class="border-secondary opacity-25 mb-4">
                        <button type="submit" name="submit" class="btn btn-save shadow-lg px-5">
                            <i class="bi bi-person-check me-2"></i> Save Profile Changes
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