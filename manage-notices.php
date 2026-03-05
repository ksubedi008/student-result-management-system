<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])==""){   
    header("Location: index.php"); 
} else {
    // For Deleting the notice
    if(isset($_GET['id'])) {
        $id=$_GET['id'];
        $sql="delete from tblnotice where id=:id";
        $query = $dbh->prepare($sql);
        $query->bindParam(':id',$id,PDO::PARAM_STR);
        $query->execute();
        echo '<script>alert("Notice deleted successfully.")</script>';
        echo "<script>window.location.href ='manage-notices.php'</script>";
    }
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SRMS | Manage Notices</title>
        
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
            
            /* FIX FOR HOVER VISIBILITY */
            .table-hover tbody tr:hover {
                background-color: rgba(56, 189, 248, 0.1) !important;
                transition: all 0.2s ease;
            }

            .table-hover tbody tr:hover td {
                color: #ffffff !important; /* Force white text on hover */
                border-color: rgba(56, 189, 248, 0.2);
            }

            .table thead th { 
                background: rgba(15, 23, 42, 0.5);
                color: var(--accent); 
                text-transform: uppercase; 
                font-size: 0.75rem; 
                letter-spacing: 1px;
                border-bottom: 2px solid var(--border-subtle);
                padding: 15px;
            }

            .notice-title { color: var(--text-main); font-weight: 600; }
            .notice-details { font-size: 0.85rem; color: var(--text-muted); max-width: 400px; }
            
            .btn-delete {
                color: #ef4444;
                background: rgba(239, 68, 68, 0.1);
                border: none;
                padding: 8px 12px;
                border-radius: 8px;
                transition: all 0.2s;
            }

            .btn-delete:hover {
                background: #ef4444;
                color: white;
            }
        </style>
    </head>
    <body>
        <?php include('includes/leftbar.php');?> 
        <?php include('includes/topbar.php');?> 

        <div class="main-content">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h2 class="text-white fw-bold m-0">Announcements</h2>
                    <p class="text-muted small">Manage all public notices and school updates.</p>
                </div>
                <a href="add-notice.php" class="btn btn-primary rounded-pill px-4">
                    <i class="bi bi-megaphone me-2"></i> New Notice
                </a>
            </div>

            <div class="table-container shadow-lg">
                <table id="noticeTable" class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Notice Title</th>
                            <th>Details</th>
                            <th>Posted On</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $sql = "SELECT * from tblnotice ORDER BY id DESC";
                        $query = $dbh->prepare($sql);
                        $query->execute();
                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                        $cnt=1;
                        if($query->rowCount() > 0) {
                            foreach($results as $result) { ?>
                            <tr>
                                <td><?php echo $cnt; ?></td>
                                <td class="notice-title"><?php echo htmlentities($result->noticeTitle);?></td>
                                <td class="notice-details"><?php echo htmlentities($result->noticeDetails);?></td>
                                <td class="small text-nowrap"><?php echo htmlentities($result->postingDate);?></td>
                                <td class="text-center">
                                    <a href="manage-notices.php?id=<?php echo $result->id;?>" 
                                       onclick="return confirm('Remove this announcement?');" 
                                       class="btn-delete" title="Delete Notice">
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
                $('#noticeTable').DataTable({
                    "pageLength": 10,
                    "language": {
                        "search": "_INPUT_",
                        "searchPlaceholder": "Search notices..."
                    }
                });
            });
        </script>
    </body>
</html>
<?php } ?>