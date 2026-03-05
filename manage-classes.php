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
        <title>SRMS | Manage Classes</title>
        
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

            /* Filter Pill Styles */
            .filter-wrapper {
                background: var(--surface);
                padding: 15px;
                border-radius: 15px;
                margin-bottom: 25px;
                border: 1px solid var(--border-subtle);
                display: flex;
                gap: 10px;
                flex-wrap: wrap;
                align-items: center;
            }

            .filter-pill {
                background: rgba(15, 23, 42, 0.5);
                border: 1px solid var(--border-subtle);
                color: var(--text-muted);
                padding: 6px 15px;
                border-radius: 20px;
                cursor: pointer;
                transition: all 0.2s;
                font-size: 0.85rem;
            }

            .filter-pill:hover, .filter-pill.active {
                background: var(--accent);
                color: var(--bg-dark);
                font-weight: 600;
                border-color: var(--accent);
            }

            /* Table Hover Fixes */
            .table-container {
                background: var(--surface);
                border-radius: 20px;
                padding: 25px;
                border: 1px solid var(--border-subtle);
            }

            .table { color: var(--text-main) !important; margin-bottom: 0; }
            
            /* THIS FIXES YOUR HOVER ISSUE */
            .table-hover tbody tr:hover {
                background-color: rgba(56, 189, 248, 0.08) !important;
                color: #fff !important; /* Forces text to stay white */
            }

            .table-hover tbody tr:hover td {
                color: #fff !important;
                border-color: rgba(56, 189, 248, 0.2);
            }

            .table thead th { 
                color: var(--accent); 
                text-transform: uppercase; 
                font-size: 0.75rem; 
                border-bottom: 2px solid var(--border-subtle);
            }

            .badge-section { background: #f59e0b; color: #000; font-weight: 700; padding: 4px 10px; border-radius: 5px; }
        </style>
    </head>
    <body>
        <?php include('includes/leftbar.php');?> 
        <?php include('includes/topbar.php');?> 

        <div class="main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-white fw-bold m-0">Class Management</h2>
                <a href="create-class.php" class="btn btn-primary rounded-pill px-4"><i class="bi bi-plus-lg"></i></a>
            </div>

            <div class="filter-wrapper shadow-sm">
                <span class="small text-uppercase fw-bold me-2" style="color:var(--accent)">Jump to:</span>
                <div class="filter-pill active" data-filter="">All Classes</div>
                <?php 
                $sql = "SELECT DISTINCT ClassNameNumeric FROM tblclasses ORDER BY ClassNameNumeric ASC";
                $query = $dbh->prepare($sql);
                $query->execute();
                $classes = $query->fetchAll(PDO::FETCH_OBJ);
                foreach($classes as $c) {
                    echo '<div class="filter-pill" data-filter="'.$c->ClassNameNumeric.'">Class '.$c->ClassNameNumeric.'</div>';
                }
                ?>
            </div>

            <div class="table-container shadow-lg">
                <table id="classTable" class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Class Name</th>
                            <th>Section</th>
                            <th>ID</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $sql = "SELECT * from tblclasses ORDER BY ClassNameNumeric ASC, Section ASC";
                        $query = $dbh->prepare($sql);
                        $query->execute();
                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                        $cnt=1;
                        foreach($results as $result) { ?>
                            <tr data-classgroup="<?php echo $result->ClassNameNumeric; ?>">
                                <td><?php echo $cnt; ?></td>
                                <td class="fw-bold text-white"><?php echo htmlentities($result->ClassName);?></td>
                                <td><span class="badge-section"><?php echo htmlentities($result->Section);?></span></td>
                                <td><code>#<?php echo htmlentities($result->ClassNameNumeric);?></code></td>
                                <td class="text-center">
                                    <a href="edit-class.php?classid=<?php echo $result->id;?>" class="text-info me-3"><i class="bi bi-pencil-square"></i></a>
                                    <a href="manage-classes.php?id=<?php echo $result->id;?>" class="text-danger" onClick="return confirm('Delete?')"><i class="bi bi-trash3"></i></a>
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
                var table = $('#classTable').DataTable({
                    "dom": 'rtp', // Hide default search, keep table & pagination
                    "pageLength": 15
                });

                // Custom Filter Logic
                $('.filter-pill').on('click', function() {
                    $('.filter-pill').removeClass('active');
                    $(this).addClass('active');
                    
                    var filterValue = $(this).attr('data-filter');
                    // This filters the "ID" column (index 3) based on the pill clicked
                    table.column(3).search(filterValue ? '#' + filterValue : '').draw();
                });
            });
        </script>
    </body>
</html>
<?php } ?>