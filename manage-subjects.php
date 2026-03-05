<?php 
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])=="") {   
    header("Location: index.php"); 
} else {

    // Code for Deletion
    if(isset($_GET['id'])) { 
        $subid=$_GET['id'];
        $sql="delete from tblsubjects where id = :subid";
        $query = $dbh->prepare($sql);
        $query->bindParam(':subid',$subid,PDO::PARAM_STR);
        $query->execute();
        echo '<script>alert("Subject removed successfully.")</script>';
        echo "<script>window.location.href ='manage-subjects.php'</script>";
    } 
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SRMS | Manage Subjects</title>
        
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

            .table-container {
                background: var(--surface);
                border-radius: 20px;
                padding: 25px;
                border: 1px solid var(--border-subtle);
                box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            }

            .table { color: var(--text-main) !important; }
            
            .table-hover tbody tr:hover {
                background-color: rgba(56, 189, 248, 0.1) !important;
            }

            .table-hover tbody tr:hover td {
                color: #ffffff !important;
            }

            .table thead th { 
                background: rgba(15, 23, 42, 0.5);
                color: var(--accent); 
                text-transform: uppercase; 
                font-size: 0.75rem; 
                letter-spacing: 1px;
                border-bottom: 2px solid var(--border-subtle);
            }

            .subject-name { color: var(--text-main); font-weight: 600; }
            .subject-code { font-family: 'Courier New', Courier, monospace; color: var(--accent); font-weight: bold; }
            
            .action-btn {
                padding: 6px 10px;
                border-radius: 8px;
                transition: all 0.2s;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }

            .btn-edit { color: #fbbf24; background: rgba(251, 191, 36, 0.1); margin-right: 5px; }
            .btn-edit:hover { background: #fbbf24; color: #000; }

            .btn-delete { color: #ef4444; background: rgba(239, 68, 68, 0.1); }
            .btn-delete:hover { background: #ef4444; color: white; }
        </style>
    </head>
    <body>
        <?php include('includes/leftbar.php');?> 
        <?php include('includes/topbar.php');?> 

        <div class="main-content">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h2 class="text-white fw-bold m-0">Subjects Library</h2>
                    <p class="text-muted small">Manage course catalog and academic codes.</p>
                </div>
                <a href="create-subject.php" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-plus-lg me-2"></i> Add New Subject
                </a>
            </div>

            <div class="table-container">
                <table id="subjectTable" class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Subject Name</th>
                            <th>Code</th>
                            <th>Created</th>
                            <th>Last Updated</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $sql = "SELECT * from tblsubjects";
                        $query = $dbh->prepare($sql);
                        $query->execute();
                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                        $cnt=1;
                        if($query->rowCount() > 0) {
                            foreach($results as $result) { ?>
                            <tr>
                                <td><?php echo $cnt; ?></td>
                                <td class="subject-name"><?php echo htmlentities($result->SubjectName);?></td>
                                <td><span class="subject-code"><?php echo htmlentities($result->SubjectCode);?></span></td>
                                <td class="small"><?php echo htmlentities($result->Creationdate);?></td>
                                <td class="small"><?php echo htmlentities($result->UpdationDate ?: 'Never');?></td>
                                <td class="text-center text-nowrap">
                                    <a href="edit-subject.php?subjectid=<?php echo $result->id;?>" class="action-btn btn-edit" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a> 
                                    <a href="manage-subjects.php?id=<?php echo $result->id;?>" 
                                       onclick="return confirm('Delete this subject permanently?')" 
                                       class="action-btn btn-delete" title="Delete">
                                        <i class="bi bi-trash3"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php $cnt++; } } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
        
        <script>
            $(document).ready(function() {
                $('#subjectTable').DataTable({
                    "pageLength": 10,
                    "language": {
                        "search": "_INPUT_",
                        "searchPlaceholder": "Search subjects..."
                    }
                });
            });
        </script>
    </body>
</html>
<?php } ?>