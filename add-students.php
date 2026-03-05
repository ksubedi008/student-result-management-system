<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])=="") {   
    header("Location: index.php"); 
} else {
    if(isset($_POST['submit'])) {
        $studentname=$_POST['fullanme'];
        $roolid=$_POST['rollid']; 
        $studentemail=$_POST['emailid']; 
        $gender=$_POST['gender']; 
        $classid=$_POST['class']; 
        $dob=$_POST['dob']; 
        $status=1;
        
        $sql="INSERT INTO tblstudents(StudentName,RollId,StudentEmail,Gender,ClassId,DOB,Status) VALUES(:studentname,:roolid,:studentemail,:gender,:classid,:dob,:status)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':studentname',$studentname,PDO::PARAM_STR);
        $query->bindParam(':roolid',$roolid,PDO::PARAM_STR);
        $query->bindParam(':studentemail',$studentemail,PDO::PARAM_STR);
        $query->bindParam(':gender',$gender,PDO::PARAM_STR);
        $query->bindParam(':classid',$classid,PDO::PARAM_STR);
        $query->bindParam(':dob',$dob,PDO::PARAM_STR);
        $query->bindParam(':status',$status,PDO::PARAM_STR);
        $query->execute();
        $lastInsertId = $dbh->lastInsertId();
        
        if($lastInsertId) {
            $msg="Student info added successfully";
        } else {
            $error="Something went wrong. Please try again";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SRMS | Student Admission</title>
        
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

            .form-control, .form-select {
                background-color: rgba(0,0,0,0.2);
                border: 1px solid var(--border-subtle);
                color: var(--text-main);
                border-radius: 8px;
                padding: 12px 15px;
                transition: all 0.3s ease;
            }

            .form-control:focus, .form-select:focus {
                background-color: rgba(0,0,0,0.3);
                border-color: var(--accent);
                color: var(--text-main);
                box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1);
            }

            .form-control::placeholder { color: #64748b; }
            
            /* Date picker icon inversion for dark mode */
            ::-webkit-calendar-picker-indicator { filter: invert(1); opacity: 0.6; cursor: pointer; }
            option { color: #000; }

            /* Custom Radio Buttons */
            .form-check-input {
                background-color: rgba(0,0,0,0.3);
                border-color: var(--border-subtle);
            }
            .form-check-input:checked {
                background-color: var(--accent);
                border-color: var(--accent);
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
                <h2 class="page-title">Student Admission</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                        <li class="breadcrumb-item">Students</li>
                        <li class="breadcrumb-item active" aria-current="page">Add Student</li>
                    </ol>
                </nav>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10"> <?php if($msg){ ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i><strong>Success!</strong> <?php echo htmlentities($msg); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php } else if($error){ ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Error!</strong> <?php echo htmlentities($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php } ?>

                    <div class="form-card">
                        <div class="mb-5 border-bottom border-secondary pb-3">
                            <h5 class="text-white mb-1"><i class="bi bi-person-plus me-2 text-info"></i> Enter Student Details</h5>
                            <p class="text-muted small mb-0">Fill out the required information to register a new student in the system.</p>
                        </div>

                        <form method="post">
                            
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="fullanme" class="form-label">Full Name</label>
                                    <input type="text" name="fullanme" class="form-control" id="fullanme" required="required" autocomplete="off" placeholder="e.g. Kamal Subedi">
                                </div>
                                
                                <div class="col-md-6 mb-4">
                                    <label for="rollid" class="form-label">Roll ID</label>
                                    <input type="text" name="rollid" class="form-control" id="rollid" maxlength="5" required="required" autocomplete="off" placeholder="e.g. 01">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" name="emailid" class="form-control" id="email" required="required" autocomplete="off" placeholder="abc@gmail.com">
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="class" class="form-label">Assigned Class</label>
                                    <select name="class" class="form-select" id="class" required="required">
                                        <option value="">Select Class...</option>
                                        <?php 
                                        $sql = "SELECT * from tblclasses";
                                        $query = $dbh->prepare($sql);
                                        $query->execute();
                                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                                        if($query->rowCount() > 0) {
                                            foreach($results as $result) { ?>
                                            <option value="<?php echo htmlentities($result->id); ?>"><?php echo htmlentities($result->ClassName); ?> &nbsp; Section-<?php echo htmlentities($result->Section); ?></option>
                                        <?php }} ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label d-block">Gender</label>
                                    <div class="d-flex gap-4 mt-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="gender" id="genderMale" value="Male" required="required" checked>
                                            <label class="form-check-label text-white" for="genderMale">Male</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="gender" id="genderFemale" value="Female" required="required">
                                            <label class="form-check-label text-white" for="genderFemale">Female</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="gender" id="genderOther" value="Other" required="required">
                                            <label class="form-check-label text-white" for="genderOther">Other</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="date" class="form-label">Date of Birth</label>
                                    <input type="date" name="dob" class="form-control" id="date" required="required">
                                </div>
                            </div>

                            <div class="text-end mt-4 pt-3 border-top border-secondary">
                                <button type="submit" name="submit" class="btn btn-submit">
                                    <i class="bi bi-person-check"></i> Register Student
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