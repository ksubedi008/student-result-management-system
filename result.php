<?php
session_start();
error_reporting(0);
include('includes/config.php');
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SRMS | Student Result</title>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
        
        <style>
            body { font-family: 'Outfit', sans-serif; background-color: #0f172a; color: #f8fafc; padding: 40px 0; }
            .result-card { background: white; color: #1e293b; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 50px rgba(0,0,0,0.3); }
            .result-header { background: #1e293b; color: white; padding: 30px; text-align: center; border-bottom: 5px solid #38bdf8; }
            .student-info { padding: 25px; background: #f8fafc; border-bottom: 1px border #e2e8f0; }
            .table thead { background: #f1f5f9; }
            .total-row { background: #f8fafc; font-weight: 700; font-size: 1.1rem; }
            .percentage-badge { background: #38bdf8; color: #0f172a; padding: 8px 15px; border-radius: 50px; font-weight: 700; }
            .print-btn { background: #6366f1; color: white; border: none; padding: 12px 25px; border-radius: 10px; transition: 0.3s; }
            .print-btn:hover { background: #4f46e5; transform: translateY(-2px); }
            @media print { .no-print { display: none; } .result-card { box-shadow: none; border: 1px solid #ddd; } }
        </style>
    </head>
    <body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                
                <div class="result-card" id="printableArea">
                    <div class="result-header">
                        <h2 class="fw-bold m-0 text-uppercase tracking-wider">Academic Transcript</h2>
                        <p class="m-0 opacity-75">Student Result Management System</p>
                    </div>

                    <?php
                    $rollid=$_POST['rollid'];
                    $classid=$_POST['class'];
                    $_SESSION['rollid']=$rollid;
                    $_SESSION['classid']=$classid;

                    $qery = "SELECT tblstudents.StudentName,tblstudents.RollId,tblclasses.ClassName,tblclasses.Section 
                             from tblstudents join tblclasses on tblclasses.id=tblstudents.ClassId 
                             where tblstudents.RollId=:rollid and tblstudents.ClassId=:classid";
                    $stmt = $dbh->prepare($qery);
                    $stmt->bindParam(':rollid',$rollid,PDO::PARAM_STR);
                    $stmt->bindParam(':classid',$classid,PDO::PARAM_STR);
                    $stmt->execute();
                    $resultss=$stmt->fetchAll(PDO::FETCH_OBJ);

                    if($stmt->rowCount() > 0) {
                        foreach($resultss as $row) { ?>
                        <div class="student-info">
                            <div class="row">
                                <div class="col-sm-6">
                                    <p class="mb-1 text-muted small uppercase">Student Name</p>
                                    <h5 class="fw-bold"><?php echo htmlentities($row->StudentName);?></h5>
                                </div>
                                <div class="col-sm-3">
                                    <p class="mb-1 text-muted small uppercase">Roll ID</p>
                                    <h5 class="fw-bold"><?php echo htmlentities($row->RollId);?></h5>
                                </div>
                                <div class="col-sm-3 text-sm-end">
                                    <p class="mb-1 text-muted small uppercase">Class</p>
                                    <h5 class="fw-bold"><?php echo htmlentities($row->ClassName);?> (<?php echo htmlentities($row->Section);?>)</h5>
                                </div>
                            </div>
                        </div>
                        <?php } ?>

                        <div class="p-4">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th class="text-center" width="10%">#</th>
                                        <th>Subject</th>
                                        <th class="text-center" width="20%">Marks Obtained</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $query ="select t.marks,SubjectId,tblsubjects.SubjectName from (select sts.RollId,sts.ClassId,tr.marks,SubjectId from tblstudents as sts join tblresult as tr on tr.StudentId=sts.StudentId) as t join tblsubjects on tblsubjects.id=t.SubjectId where (t.RollId=:rollid and t.ClassId=:classid)";
                                    $query= $dbh -> prepare($query);
                                    $query->bindParam(':rollid',$rollid,PDO::PARAM_STR);
                                    $query->bindParam(':classid',$classid,PDO::PARAM_STR);
                                    $query-> execute();  
                                    $results = $query -> fetchAll(PDO::FETCH_OBJ);
                                    $cnt=1;
                                    $totalMarksSum=0;

                                    foreach($results as $result){ ?>
                                        <tr>
                                            <td class="text-center text-muted"><?php echo $cnt;?></td>
                                            <td class="fw-600"><?php echo htmlentities($result->SubjectName);?></td>
                                            <td class="text-center fw-bold text-primary"><?php echo htmlentities($totalmarks=$result->marks);?></td>
                                        </tr>
                                    <?php 
                                        $totalMarksSum += $totalmarks;
                                        $cnt++; 
                                    } 
                                    $outOf = ($cnt-1) * 100;
                                    $percentage = ($totalMarksSum / $outOf) * 100;
                                    ?>
                                    
                                    <tr class="total-row">
                                        <td colspan="2" class="text-end">Aggregate Total</td>
                                        <td class="text-center text-dark"><?php echo $totalMarksSum; ?> / <?php echo $outOf; ?></td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-between align-items-center mt-4 p-3 border rounded-3 bg-light">
                                <div>
                                    <span class="text-muted small d-block">Overall Performance</span>
                                    <h4 class="m-0 fw-bold"><?php echo ($percentage >= 35) ? '<span class="text-success">PASSED</span>' : '<span class="text-danger">FAILED</span>'; ?></h4>
                                </div>
                                <div class="text-end">
                                    <span class="percentage-badge"><?php echo number_format($percentage, 2); ?>%</span>
                                </div>
                            </div>
                        </div>

                    <?php } else { ?>
                        <div class="p-5 text-center text-dark">
                            <i class="bi bi-exclamation-circle text-warning display-4"></i>
                            <h4 class="mt-3">Authentication Failed</h4>
                            <p class="text-muted">No record found for Roll ID: <strong><?php echo htmlentities($rollid); ?></strong></p>
                        </div>
                    <?php } ?>
                </div>

                <div class="mt-4 d-flex justify-content-between no-print px-2">
                    <a href="find-result.php" class="text-white-50 text-decoration-none small">
                        <i class="bi bi-arrow-left me-1"></i> Search Another Result
                    </a>
                    <button class="print-btn shadow" onclick="printResult()">
                        <i class="bi bi-printer-fill me-2"></i> Print Transcript
                    </button>
                </div>

            </div>
        </div>
    </div>

    <script>
        function printResult() {
            window.print();
        }
    </script>
    </body>
</html>