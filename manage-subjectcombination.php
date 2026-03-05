<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])=="") {   
    header("Location: index.php"); 
} else {
    // Activate Subject
    if(isset($_GET['acid'])) {
        $acid=intval($_GET['acid']);
        $status=1;
        $sql="update tblsubjectcombination set status=:status where id=:acid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':acid',$acid,PDO::PARAM_STR);
        $query->bindParam(':status',$status,PDO::PARAM_STR);
        $query->execute();
        $msg="Subject activated successfully";
    }

    // Deactivate Subject
    if(isset($_GET['did'])) {
        $did=intval($_GET['did']);
        $status=0;
        $sql="update tblsubjectcombination set status=:status where id=:did";
        $query = $dbh->prepare($sql);
        $query->bindParam(':did',$did,PDO::PARAM_STR);
        $query->bindParam(':status',$status,PDO::PARAM_STR);
        $query->execute();
        $msg="Subject deactivated successfully";
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SRMS | Manage Subject Combination</title>
        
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
                --border-subtle: rgba(255,255,255,0.08);
            }

            body {
                font-family: 'Outfit', sans-serif;
                background-color: var(--bg-dark);
                color: var(--text-muted);
            }

            .main-content { margin-left: 260px; padding: 40px; min-height: 100vh; }
            @media (max-width: 768px) { .main-content { margin-left: 0; padding: 20px; } }

            /* Filter Bar */
            .filter-wrapper {
                background: var(--surface);
                padding: 15px;
                border-radius: 15px;
                margin-bottom: 25px;
                border: 1px solid var(--border-subtle);
                display: flex; gap: 10px; flex-wrap: wrap; align-items: center;
            }

            .filter-pill {
                background: rgba(15, 23, 42, 0.5);
                border: 1px solid var(--border-subtle);
                color: var(--text-muted);
                padding: 6px 15px; border-radius: 20px; cursor: pointer; transition: 0.2s; font-size: 0.85rem;
            }

            .filter-pill:hover, .filter-pill.active {
                background: var(--accent); color: var(--bg-dark); font-weight: 600;
            }

            .table-container {
                background: var(--surface); border-radius: 20px; padding: 25px; border: 1px solid var(--border-subtle);
            }

            .table { color: var(--text-main) !important; }
            
            /* Visibility Fix on Hover */
            .table-hover tbody tr:hover {
                background-color: rgba(56, 189, 248, 0.1) !important;
            }
            .table-hover tbody tr:hover td {
                color: #fff !important;
            }

            .badge-active { background: #22c55e; color: #fff; padding: 4px 10px; border-radius: 6px; font-size: 11px; }
            .badge-inactive { background: #ef4444; color: #fff; padding: 4px 10px; border-radius: 6px; font-size: 11px; }
        </style>
    </head>
    <body>
        <?php include('includes/leftbar.php');?> 
        <?php include('includes/topbar.php');?> 

        <div class="main-content">
            <h2 class="text-white fw-bold mb-4">Subject Combinations</h2>

            <div class="filter-wrapper shadow-sm">
                <span class="small text-uppercase fw-bold me-2" style="color:var(--accent)">Class Filter:</span>
                <div class="filter-pill active" data-filter="">All</div>
                <?php 
                $sql_c = "SELECT DISTINCT ClassName FROM tblclasses ORDER BY ClassName ASC";
                $query_c = $dbh->prepare($sql_c); $query_c->execute();
                $classes = $query_c->fetchAll(PDO::FETCH_OBJ);
                foreach($classes as $c) {
                    echo '<div class="filter-pill" data-filter="'.$c->ClassName.'">'.$c->ClassName.'</div>';
                }
                ?>
            </div>

            <div class="table-container shadow-lg">
                <table id="comboTable" class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Class Level</th>
                            <th>Section</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th class="text-center">Toggle</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $sql = "SELECT tblclasses.ClassName, tblclasses.Section, tblsubjects.SubjectName, 
                               tblsubjectcombination.id as scid, tblsubjectcombination.status 
                               FROM tblsubjectcombination 
                               JOIN tblclasses ON tblclasses.id=tblsubjectcombination.ClassId 
                               JOIN tblsubjects ON tblsubjects.id=tblsubjectcombination.SubjectId
                               ORDER BY tblclasses.ClassName ASC, tblclasses.Section ASC";
                        $query = $dbh->prepare($sql);
                        $query->execute();
                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                        $cnt=1;
                        foreach($results as $result) { ?>
                            <tr>
                                <td><?php echo $cnt; ?></td>
                                <td class="fw-bold text-white"><?php echo htmlentities($result->ClassName);?></td>
                                <td><span class="text-warning">Section <?php echo htmlentities($result->Section);?></span></td>
                                <td><?php echo htmlentities($result->SubjectName);?></td>
                                <td>
                                    <?php echo ($result->status == 1) 
                                        ? '<span class="badge-active">Active</span>' 
                                        : '<span class="badge-inactive">Inactive</span>'; ?>
                                </td>
                                <td class="text-center">
                                    <?php if($result->status == 0) { ?>
                                        <a href="manage-subjectcombination.php?acid=<?php echo $result->scid;?>" 
                                           class="btn btn-sm btn-outline-success" onclick="return confirm('Activate this subject?');">
                                           <i class="bi bi-check-circle"></i>
                                        </a>
                                    <?php } else { ?>
                                        <a href="manage-subjectcombination.php?did=<?php echo $result->scid;?>" 
                                           class="btn btn-sm btn-outline-danger" onclick="return confirm('Deactivate this subject?');">
                                           <i class="bi bi-slash-circle"></i>
                                        </a>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php $cnt++; } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
        
        <script>
            $(document).ready(function() {
                var table = $('#comboTable').DataTable({
                    "dom": 'rtp',
                    "pageLength": 20
                });

                $('.filter-pill').on('click', function() {
                    $('.filter-pill').removeClass('active');
                    $(this).addClass('active');
                    // Filter the "Class Level" column (index 1)
                    table.column(1).search($(this).attr('data-filter')).draw();
                });
            });
        </script>
    </body>
</html>
<?php } ?>