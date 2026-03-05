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
        <title>SRMS | Manage Students</title>
        
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css"/>
        
        <style>
            :root {
                --bg-dark: #0f172a; /* Deep background */
                --surface: #1e293b; /* Card background */
                --accent: #0ea5e9;  /* Electric blue */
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
            .page-title { 
                font-weight: 700; 
                color: var(--text-main); 
                margin: 0; 
                font-size: 1.5rem; 
            }
            .breadcrumb { background: transparent; padding: 0; margin: 0; font-size: 0.85rem;}
            .breadcrumb a { color: var(--accent); text-decoration: none; }
            .breadcrumb-item.active { color: var(--text-muted); }
            .breadcrumb-item+.breadcrumb-item::before { color: #475569; }

            /* Dark Card */
            .data-card {
                background: var(--surface);
                border-radius: 12px;
                padding: 30px;
                border: 1px solid var(--border-subtle);
                box-shadow: 0 10px 30px -10px rgba(0,0,0,0.5);
            }

            /* Filter Bar */
            .filter-section {
                padding-bottom: 25px;
                margin-bottom: 25px;
                border-bottom: 1px dashed var(--border-subtle);
            }
            .form-select {
                background-color: rgba(0,0,0,0.2);
                border: 1px solid var(--border-subtle);
                color: var(--text-main);
                border-radius: 8px;
                padding: 10px 15px;
            }
            .form-select:focus { background-color: rgba(0,0,0,0.3); border-color: var(--accent); color: var(--text-main); box-shadow: none; }
            
            .btn-filter {
                background-color: var(--accent);
                color: #fff;
                border: none;
                font-weight: 600;
                border-radius: 8px;
                padding: 10px 20px;
                transition: all 0.2s;
            }
            .btn-filter:hover { background-color: #0284c7; color: white; }
            
            .btn-reset {
                background-color: rgba(255,255,255,0.05);
                color: var(--text-muted);
                border: none;
                font-weight: 600;
                border-radius: 8px;
                padding: 10px 20px;
            }
            .btn-reset:hover { background-color: rgba(255,255,255,0.1); color: var(--text-main); }

            /* Dark Table */
            .table { margin-top: 10px; color: var(--text-muted); }
            table.dataTable > thead > tr > th {
                color: var(--text-muted) !important;
                font-size: 0.8rem;
                text-transform: uppercase;
                border-bottom: 1px solid var(--border-subtle);
                padding-bottom: 15px;
            }
            table.dataTable > tbody > tr > td {
                vertical-align: middle;
                padding: 16px 10px;
                border-bottom: 1px dashed var(--border-subtle);
            }
            table.dataTable.table-striped > tbody > tr:nth-of-type(odd) { background-color: transparent; }
            table.dataTable > tbody > tr:hover { background-color: rgba(255,255,255,0.02); }
            
            .student-name { color: var(--text-main); font-weight: 600; font-size: 0.95rem; }

            /* Neon Badges */
            .status-badge { padding: 5px 12px; border-radius: 6px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; }
            .status-active { background: rgba(16, 185, 129, 0.1); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.2); }
            .status-blocked { background: rgba(239, 68, 68, 0.1); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.2); }

            /* Action Buttons */
            .btn-action {
                border-radius: 6px;
                padding: 6px 12px;
                font-size: 0.8rem;
                font-weight: 600;
                border: none;
                margin-right: 5px;
            }
            .btn-edit { background: rgba(14, 165, 233, 0.1); color: var(--accent); }
            .btn-edit:hover { background: var(--accent); color: white; }
            .btn-view { background: rgba(245, 158, 11, 0.1); color: #fbbf24; }
            .btn-view:hover { background: #fbbf24; color: #1e293b; }

            /* Fix DataTables Inputs for Dark Mode */
            .dataTables_wrapper .dataTables_filter input {
                border: 1px solid var(--border-subtle);
                border-radius: 6px;
                padding: 6px 12px;
                background: rgba(0,0,0,0.2);
                color: var(--text-main);
                outline: none;
            }
            .dataTables_wrapper .dataTables_length select { 
                border-radius: 6px; 
                border: 1px solid var(--border-subtle); 
                background: rgba(0,0,0,0.2);
                color: var(--text-main);
            }
            .dataTables_wrapper .dataTables_info, 
            .dataTables_wrapper .dataTables_paginate .paginate_button.disabled { 
                color: var(--text-muted) !important; 
            }
            .dataTables_wrapper .dataTables_paginate .paginate_button.current {
                background: var(--accent) !important;
                color: white !important;
                border: none;
            }
        </style>
    </head>
    <body>

        <?php include('includes/leftbar.php');?> 
        <?php include('includes/topbar.php');?> 

        <div class="main-content">
            
            <div class="page-header">
                <h2 class="page-title">Manage Students</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                        <li class="breadcrumb-item">Students</li>
                        <li class="breadcrumb-item active" aria-current="page">Manage</li>
                    </ol>
                </nav>
            </div>

            <div class="data-card">
                
                <div class="filter-section">
                    <form method="post" class="row g-3 align-items-center">
                        <div class="col-md-6">
                            <select name="class_id" class="form-select" required>
                                <option value="" style="color: #000;">Filter by Class & Section...</option>
                                <?php 
                                $sql_classes = "SELECT * from tblclasses";
                                $query_classes = $dbh->prepare($sql_classes);
                                $query_classes->execute();
                                $results_classes = $query_classes->fetchAll(PDO::FETCH_OBJ);
                                if($query_classes->rowCount() > 0) {
                                    foreach($results_classes as $result_class) { ?>
                                        <option value="<?php echo htmlentities($result_class->id); ?>" style="color: #000;" <?php if(isset($_POST['class_id']) && $_POST['class_id'] == $result_class->id) echo 'selected'; ?>>
                                            <?php echo htmlentities($result_class->ClassName); ?> - Section <?php echo htmlentities($result_class->Section); ?>
                                        </option>
                                <?php }} ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" name="filter" class="btn btn-filter w-100">
                                Apply Filter
                            </button>
                        </div>
                        <div class="col-md-3">
                            <a href="manage-students.php" class="btn btn-reset w-100 text-center text-decoration-none d-block">
                                Clear
                            </a>
                        </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table id="studentsTable" class="table table-borderless align-middle" style="width:100%">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student Name</th>
                                <th>Roll Id</th>
                                <th>Class</th>
                                <th>Reg Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if(isset($_POST['filter']) && !empty($_POST['class_id'])) {
                                $class_filter = $_POST['class_id'];
                                $sql = "SELECT tblstudents.StudentName,tblstudents.RollId,tblstudents.RegDate,tblstudents.StudentId,tblstudents.Status,tblclasses.ClassName,tblclasses.Section from tblstudents join tblclasses on tblclasses.id=tblstudents.ClassId WHERE tblstudents.ClassId = :class_filter";
                                $query = $dbh->prepare($sql);
                                $query->bindParam(':class_filter', $class_filter, PDO::PARAM_STR);
                            } else {
                                $sql = "SELECT tblstudents.StudentName,tblstudents.RollId,tblstudents.RegDate,tblstudents.StudentId,tblstudents.Status,tblclasses.ClassName,tblclasses.Section from tblstudents join tblclasses on tblclasses.id=tblstudents.ClassId";
                                $query = $dbh->prepare($sql);
                            }
                            
                            $query->execute();
                            $results=$query->fetchAll(PDO::FETCH_OBJ);
                            $cnt=1;
                            if($query->rowCount() > 0) {
                                foreach($results as $result) { ?>
                                <tr>
                                    <td><?php echo htmlentities($cnt);?></td>
                                    <td class="student-name"><?php echo htmlentities($result->StudentName);?></td>
                                    <td>#<?php echo htmlentities($result->RollId);?></td>
                                    <td><?php echo htmlentities($result->ClassName);?> (<?php echo htmlentities($result->Section);?>)</td>
                                    <td><?php echo date('d M Y', strtotime($result->RegDate));?></td>
                                    <td>
                                        <?php if($result->Status==1){
                                            echo '<span class="status-badge status-active">Active</span>';
                                        } else {
                                            echo '<span class="status-badge status-blocked">Blocked</span>';
                                        } ?>
                                    </td>
                                    <td>
                                        <a href="edit-student.php?stid=<?php echo htmlentities($result->StudentId);?>" class="btn-action btn-edit d-inline-block text-decoration-none">
                                            Edit
                                        </a> 
                                        <a href="edit-result.php?stid=<?php echo htmlentities($result->StudentId);?>" class="btn-action btn-view d-inline-block text-decoration-none">
                                            Result
                                        </a> 
                                    </td>
                                </tr>
                            <?php $cnt=$cnt+1; } } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php include('includes/footer.php');?> 

        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

        <script>
            $(document).ready(function() {
                $('#studentsTable').DataTable({
                    "pageLength": 10,
                    "info": false,
                    "language": {
                        "search": "",
                        "searchPlaceholder": "Search records..."
                    }
                });
            });
        </script>
    </body>
</html>
<?php } ?>