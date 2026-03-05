<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])=="") {   
    header("Location: index.php"); 
} else {
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SRMS | Manage Results</title>
        
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
        
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css"/>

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

            .table-card {
                background: var(--surface);
                border-radius: 16px;
                padding: 25px;
                border: 1px solid var(--border-subtle);
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.2);
            }

            .table { color: var(--text-main); }
            .table thead th { 
                background: rgba(15, 23, 42, 0.5); 
                color: var(--accent); 
                border-bottom: 2px solid var(--border-subtle);
                font-weight: 600;
                text-transform: uppercase;
                font-size: 0.8rem;
                letter-spacing: 0.5px;
            }

            .table td { vertical-align: middle; border-color: var(--border-subtle); }

            .badge-active { background: rgba(34, 197, 94, 0.15); color: #4ade80; border: 1px solid rgba(74, 222, 128, 0.2); }
            .badge-blocked { background: rgba(239, 68, 68, 0.15); color: #f87171; border: 1px solid rgba(248, 113, 113, 0.2); }

            .btn-edit {
                background: rgba(56, 189, 248, 0.1);
                color: var(--accent);
                border: 1px solid rgba(56, 189, 248, 0.2);
                transition: all 0.2s;
            }

            .btn-edit:hover { background: var(--accent); color: #0f172a; }

            /* DataTables Customization */
            .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter { color: var(--text-muted) !important; margin-bottom: 20px; }
            .form-select, .form-control { background-color: var(--bg-dark); border: 1px solid var(--border-subtle); color: white; }
            .page-link { background-color: var(--surface); border-color: var(--border-subtle); color: var(--accent); }
            .active > .page-link { background-color: var(--accent); border-color: var(--accent); color: #0f172a; }
        </style>
    </head>
    <body>

        <?php include('includes/leftbar.php');?> 
        <?php include('includes/topbar.php');?> 

        <div class="main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="text-white fw-bold mb-1">Manage Results</h2>
                    <p class="text-muted">Viewing results categorized by Class and Section</p>
                </div>
                <a href="add-result.php" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-plus-lg me-2"></i> Add New Result
                </a>
            </div>

            <div class="table-card">
                <table id="resultsTable" class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Student Name</th>
                            <th>Roll ID</th>
                            <th>Class (Section)</th>
                            <th>Reg Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Note: Using DISTINCT to avoid duplicate student rows when they have multiple subject marks
                        $sql = "SELECT DISTINCT tblstudents.StudentName, tblstudents.RollId, tblstudents.RegDate, 
                                tblstudents.StudentId, tblstudents.Status, tblclasses.ClassName, tblclasses.Section 
                                FROM tblresult 
                                JOIN tblstudents ON tblstudents.StudentId=tblresult.StudentId 
                                JOIN tblclasses ON tblclasses.id=tblstudents.ClassId";
                        $query = $dbh->prepare($sql);
                        $query->execute();
                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                        $cnt=1;
                        if($query->rowCount() > 0) {
                            foreach($results as $result) { ?>
                            <tr>
                                <td><?php echo htmlentities($cnt);?></td>
                                <td class="fw-bold text-white"><?php echo htmlentities($result->StudentName);?></td>
                                <td><code class="text-accent"><?php echo htmlentities($result->RollId);?></code></td>
                                <td><?php echo htmlentities($result->ClassName);?> (<?php echo htmlentities($result->Section);?>)</td>
                                <td><?php echo date('M d, Y', strtotime($result->RegDate));?></td>
                                <td>
                                    <?php if($result->Status==1) { ?>
                                        <span class="badge badge-active">Active</span>
                                    <?php } else { ?>
                                        <span class="badge badge-blocked">Blocked</span>
                                    <?php } ?>
                                </td>
                                <td>
                                    <a href="edit-result.php?stid=<?php echo htmlentities($result->StudentId);?>" class="btn btn-sm btn-edit">
                                        <i class="bi bi-pencil-square me-1"></i> Edit
                                    </a>
                                </td>
                            </tr>
                        <?php $cnt=$cnt+1; } } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

        <script>
            $(document).ready(function() {
                $('#resultsTable').DataTable({
                    "pageLength": 10,
                    "language": {
                        "search": "_INPUT_",
                        "searchPlaceholder": "Search results..."
                    }
                });
            });
        </script>
    </body>
</html>
<?php } ?>