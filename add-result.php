<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])=="") {   
    header("Location: index.php"); 
} else {
    if(isset($_POST['submit'])) {
        $marks=array();
        $class=$_POST['class'];
        $studentid=$_POST['studentid']; 
        $mark=$_POST['marks'];

        $stmt = $dbh->prepare("SELECT tblsubjects.SubjectName,tblsubjects.id FROM tblsubjectcombination join  tblsubjects on  tblsubjects.id=tblsubjectcombination.SubjectId WHERE tblsubjectcombination.ClassId=:cid order by tblsubjects.SubjectName");
        $stmt->execute(array(':cid' => $class));
        $sid1=array();
        while($row=$stmt->fetch(PDO::FETCH_ASSOC)) {
            array_push($sid1,$row['id']);
        } 
          
        for($i=0;$i<count($mark);$i++){
            $mar=$mark[$i];
            $sid=$sid1[$i];
            $sql="INSERT INTO  tblresult(StudentId,ClassId,SubjectId,marks) VALUES(:studentid,:class,:sid,:marks)";
            $query = $dbh->prepare($sql);
            $query->bindParam(':studentid',$studentid,PDO::PARAM_STR);
            $query->bindParam(':class',$class,PDO::PARAM_STR);
            $query->bindParam(':sid',$sid,PDO::PARAM_STR);
            $query->bindParam(':marks',$mar,PDO::PARAM_STR);
            $query->execute();
            $lastInsertId = $dbh->lastInsertId();
            if($lastInsertId) {
                $msg="Result info added successfully";
            } else {
                $error="Something went wrong. Please try again";
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SRMS | Declare Result</title>
        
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

            /* Global styling for inputs so the AJAX-injected inputs look dark too */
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
            
            /* To make sure options in dropdown are readable in light mode browsers */
            option { color: #000; }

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
            
            /* Spacing for AJAX injected content */
            #subject p { color: var(--text-main); margin-bottom: 10px; }
        </style>
    </head>
    <body>

        <?php include('includes/leftbar.php');?> 
        <?php include('includes/topbar.php');?> 

        <div class="main-content">
            
            <div class="page-header">
                <h2 class="page-title">Declare Result</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                        <li class="breadcrumb-item">Student Result</li>
                        <li class="breadcrumb-item active" aria-current="page">Declare Result</li>
                    </ol>
                </nav>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    
                    <?php if($msg){ ?>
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
                        <div class="mb-4">
                            <h5 class="text-white mb-1"><i class="bi bi-award me-2 text-info"></i> Enter Student Marks</h5>
                            <p class="text-muted small">Select a class and student to dynamically load their subjects.</p>
                        </div>

                        <form method="post">
                            <div class="mb-4">
                                <label for="classid" class="form-label">Class</label>
                                <select name="class" class="form-select clid" id="classid" onChange="getStudent(this.value);" required="required">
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

                            <div class="mb-4">
                                <label for="studentid" class="form-label">Student Name</label>
                                <select name="studentid" class="form-select stid" id="studentid" required="required" onChange="getresult(this.value);">
                                    <option value="">Select Class First...</option>
                                </select>
                            </div>

                            <div id="reslt" class="mb-3"></div>
                            
                            <div class="mb-4">
                                <div id="subject"></div>
                            </div>

                            <div class="text-end mt-4">
                                <button type="submit" name="submit" id="submit" class="btn btn-submit">
                                    Save Result <i class="bi bi-save"></i>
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

        <script>
            function getStudent(val) {
                $.ajax({
                    type: "POST",
                    url: "get_student.php",
                    data: 'classid=' + val,
                    success: function(data){
                        $("#studentid").html(data);
                    }
                });
                
                $.ajax({
                    type: "POST",
                    url: "get_student.php",
                    data: 'classid1=' + val,
                    success: function(data){
                        $("#subject").html(data);
                    }
                });
            }

            function getresult(val, clid) {   
                var clid = $(".clid").val();
                var val = $(".stid").val();
                var abh = clid + '$' + val;
                
                $.ajax({
                    type: "POST",
                    url: "get_student.php",
                    data: 'studclass=' + abh,
                    success: function(data){
                        $("#reslt").html(data);
                    }
                });
            }
        </script>
    </body>
</html>
<?php } ?>