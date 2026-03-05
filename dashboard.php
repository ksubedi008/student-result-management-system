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
        <title>SRMS | Admin Dashboard</title>
        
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

            /* Dashboard Header */
            .page-header {
                display: flex;
                flex-direction: column;
                margin-bottom: 40px;
            }
            .welcome-text { font-size: 1.8rem; font-weight: 700; color: var(--text-main); margin-bottom: 5px; }
            .welcome-text span { color: var(--accent); }
            
            /* Stat Cards */
            .stat-card {
                background: var(--surface);
                border-radius: 16px;
                padding: 25px 30px;
                border: 1px solid var(--border-subtle);
                box-shadow: 0 10px 30px -10px rgba(0,0,0,0.4);
                display: flex;
                align-items: center;
                justify-content: space-between;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                text-decoration: none;
                color: var(--text-main);
                position: relative;
                overflow: hidden;
            }

            .stat-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 20px 40px -10px rgba(0,0,0,0.6);
                color: var(--text-main);
                border-color: rgba(255,255,255,0.1);
            }

            /* The little background glow effect on hover */
            .stat-card::after {
                content: '';
                position: absolute;
                top: 0; left: 0; right: 0; bottom: 0;
                background: radial-gradient(circle at top right, rgba(255,255,255,0.05), transparent 60%);
                opacity: 0;
                transition: opacity 0.3s ease;
            }
            .stat-card:hover::after { opacity: 1; }

            .stat-info h3 { 
                font-size: 2.5rem; 
                font-weight: 800; 
                margin: 0 0 5px 0; 
                letter-spacing: -1px;
            }
            .stat-info p { 
                color: var(--text-muted); 
                margin: 0; 
                font-size: 0.9rem; 
                text-transform: uppercase; 
                letter-spacing: 1px; 
                font-weight: 600;
            }

            /* Custom Icon Colors */
            .stat-icon {
                width: 65px;
                height: 65px;
                border-radius: 16px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 2rem;
            }
            .icon-blue { background: rgba(14, 165, 233, 0.1); color: #0ea5e9; }
            .icon-purple { background: rgba(168, 85, 247, 0.1); color: #a855f7; }
            .icon-orange { background: rgba(249, 115, 22, 0.1); color: #f97316; }
            .icon-green { background: rgba(34, 197, 94, 0.1); color: #22c55e; }

            /* Animations */
            @keyframes fadeUp {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-card { opacity: 0; animation: fadeUp 0.6s ease forwards; }
            .delay-1 { animation-delay: 0.1s; }
            .delay-2 { animation-delay: 0.2s; }
            .delay-3 { animation-delay: 0.3s; }
            .delay-4 { animation-delay: 0.4s; }
        </style>
    </head>
    <body>

        <?php include('includes/leftbar.php');?> 
        <?php include('includes/topbar.php');?> 

        <div class="main-content">
            
            <div class="page-header">
                <div class="welcome-text">Welcome back, <span>Admin</span></div>
                <p>Here's a quick overview of what's happening today.</p>
            </div>

            <div class="row">
                
                <div class="col-xl-3 col-md-6 mb-4">
                    <?php 
                    $sql1 ="SELECT StudentId from tblstudents";
                    $query1 = $dbh->prepare($sql1);
                    $query1->execute();
                    $totalstudents=$query1->rowCount();
                    ?>
                    <a href="manage-students.php" class="stat-card animate-card delay-1">
                        <div class="stat-info">
                            <h3 class="counter" data-target="<?php echo htmlentities($totalstudents);?>">0</h3>
                            <p>Total Students</p>
                        </div>
                        <div class="stat-icon icon-blue">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </a>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <?php 
                    $sql ="SELECT id from tblsubjects";
                    $query = $dbh->prepare($sql);
                    $query->execute();
                    $totalsubjects=$query->rowCount();
                    ?>
                    <a href="manage-subjects.php" class="stat-card animate-card delay-2">
                        <div class="stat-info">
                            <h3 class="counter" data-target="<?php echo htmlentities($totalsubjects);?>">0</h3>
                            <p>Subjects Listed</p>
                        </div>
                        <div class="stat-icon icon-purple">
                            <i class="bi bi-book-half"></i>
                        </div>
                    </a>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <?php 
                    $sql2 ="SELECT id from tblclasses";
                    $query2 = $dbh->prepare($sql2);
                    $query2->execute();
                    $totalclasses=$query2->rowCount();
                    ?>
                    <a href="manage-classes.php" class="stat-card animate-card delay-3">
                        <div class="stat-info">
                            <h3 class="counter" data-target="<?php echo htmlentities($totalclasses);?>">0</h3>
                            <p>Total Classes</p>
                        </div>
                        <div class="stat-icon icon-orange">
                            <i class="bi bi-building"></i>
                        </div>
                    </a>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <?php 
                    $sql3="SELECT distinct StudentId from tblresult";
                    $query3 = $dbh->prepare($sql3);
                    $query3->execute();
                    $totalresults=$query3->rowCount();
                    ?>
                    <a href="manage-results.php" class="stat-card animate-card delay-4">
                        <div class="stat-info">
                            <h3 class="counter" data-target="<?php echo htmlentities($totalresults);?>">0</h3>
                            <p>Results Declared</p>
                        </div>
                        <div class="stat-icon icon-green">
                            <i class="bi bi-clipboard-check-fill"></i>
                        </div>
                    </a>
                </div>

            </div>

            <?php include('includes/footer.php');?> 

        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
        
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const counters = document.querySelectorAll('.counter');
                
                counters.forEach(counter => {
                    const target = +counter.getAttribute('data-target');
                    const duration = 1500; // 1.5 seconds animation
                    const increment = target / (duration / 16); // roughly 60fps
                    let current = 0;
                    
                    const updateCounter = () => {
                        current += increment;
                        if(current < target) {
                            counter.innerText = Math.ceil(current);
                            requestAnimationFrame(updateCounter);
                        } else {
                            counter.innerText = target; // Ensure it ends exactly on the target
                        }
                    };
                    
                    if(target > 0) {
                        updateCounter();
                    } else {
                        counter.innerText = '0';
                    }
                });
            });
        </script>
    </body>
</html>
<?php } ?>