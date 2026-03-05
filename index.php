<?php
error_reporting(0);
include('includes/config.php'); 
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>SRMS | Student Portal</title>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" />
        
        <style>
            :root {
                --bg-dark: #0f172a;
                --surface: #1e293b;
                --accent: #0ea5e9; /* Electric Blue */
                --text-main: #f8fafc;
                --text-muted: #94a3b8;
            }

            body { 
                font-family: 'Outfit', sans-serif; 
                background-color: var(--bg-dark); 
                color: var(--text-main); 
                overflow-x: hidden;
            }
            
            /* Animations */
            @keyframes fadeUp {
                0% { opacity: 0; transform: translateY(30px); }
                100% { opacity: 1; transform: translateY(0); }
            }
            @keyframes pulseGlow {
                0% { box-shadow: 0 0 0 0 rgba(14, 165, 233, 0.4); }
                70% { box-shadow: 0 0 0 10px rgba(14, 165, 233, 0); }
                100% { box-shadow: 0 0 0 0 rgba(14, 165, 233, 0); }
            }

            /* Navbar */
            .navbar { 
                background: rgba(15, 23, 42, 0.8) !important; 
                backdrop-filter: blur(10px); 
                border-bottom: 1px solid rgba(255,255,255,0.05);
                padding: 15px 0; 
            }
            .navbar-brand { 
                color: var(--text-main) !important;
                font-weight: 800; 
                letter-spacing: 1px;
            }
            .navbar-brand span { color: var(--accent); }
            .nav-link { 
                color: var(--text-muted) !important; 
                font-weight: 600; 
                transition: color 0.3s; 
            }
            .nav-link:hover { color: var(--accent) !important; }
            
            .btn-login { 
                background: var(--accent); 
                color: #fff !important; 
                border-radius: 8px; 
                padding: 8px 24px !important; 
                transition: all 0.3s ease;
            }
            .btn-login:hover { 
                background: #0284c7;
                transform: translateY(-2px);
                animation: pulseGlow 1.5s infinite;
            }
            
            /* Hero */
            .hero { 
                padding: 160px 0 100px;
                background: radial-gradient(circle at 50% -20%, #1e3a8a 0%, var(--bg-dark) 50%);
                animation: fadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }
            .hero-title { 
                font-size: 4rem; 
                font-weight: 800; 
                margin-bottom: 20px; 
            }
            .hero-title span { color: var(--accent); }
            
            /* Notice Board */
            .notice-section {
                opacity: 0;
                animation: fadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.3s forwards;
            }
            .notice-card { 
                background: var(--surface); 
                border-radius: 16px; 
                border: 1px solid rgba(255,255,255,0.05);
                box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); 
                overflow: hidden; 
            }
            .notice-header { 
                background: rgba(0,0,0,0.2); 
                padding: 20px 30px; 
                font-weight: 600; 
                border-bottom: 1px solid rgba(255,255,255,0.05);
            }
            
            .notice-list { 
                list-style: none; padding: 0; margin: 0; 
                max-height: 400px; overflow-y: auto; 
            }
            .notice-list::-webkit-scrollbar { width: 4px; }
            .notice-list::-webkit-scrollbar-thumb { background: var(--accent); border-radius: 4px; }
            
            .notice-item { 
                padding: 20px 30px; 
                border-bottom: 1px solid rgba(255,255,255,0.05); 
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                border-left: 3px solid transparent;
            }
            
            /* The Hover Magic */
            .notice-item:hover { 
                background: rgba(255,255,255,0.03); 
                transform: translateX(10px) scale(1.01); 
                border-left: 3px solid var(--accent);
                box-shadow: -5px 0 15px rgba(14, 165, 233, 0.1);
            }
            .notice-item a { 
                color: var(--text-main); 
                text-decoration: none; 
                font-weight: 600; 
                font-size: 1.1rem; 
                display: block;
            }
            .notice-item:hover a { color: var(--accent); }
            .notice-item .date { color: var(--text-muted); font-size: 0.85rem; margin-top: 5px; display: block; }
            
        </style>
    </head>
    <body>
        
        <nav class="navbar navbar-expand-lg fixed-top">
            <div class="container">
                <a class="navbar-brand" href="index.php">SRMS<span>.</span></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
                    <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
                </button>
                <div class="collapse navbar-collapse" id="navContent">
                    <ul class="navbar-nav ms-auto align-items-center">
                        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="find-result.php">Check Results</a></li>
                        <li class="nav-item ms-lg-4"><a class="nav-link btn-login" href="admin-login.php">Admin Login</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <header class="hero text-center">
            <div class="container">
                <h1 class="hero-title">Student Results<span>.</span></h1>
                <p class="lead text-muted mb-0">Fast, secure, and right at your fingertips.</p>
            </div>
        </header>

        <section class="notice-section pb-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="notice-card">
                            <div class="notice-header d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-bell me-2"></i>Live Announcements</span>
                                <span class="badge bg-info text-dark rounded-pill">Active</span>
                            </div>
                            <ul class="notice-list">
                                <?php 
                                $sql = "SELECT * from tblnotice ORDER BY id DESC";
                                $query = $dbh->prepare($sql);
                                $query->execute();
                                $results=$query->fetchAll(PDO::FETCH_OBJ);
                                if($query->rowCount() > 0) {
                                    foreach($results as $result) { ?>                       
                                        <li class="notice-item">
                                            <a href="notice-details.php?nid=<?php echo htmlentities($result->id);?>" target="_blank">
                                                <?php echo htmlentities($result->noticeTitle);?>
                                            </a>
                                            <span class="date"><?php echo htmlentities($result->postingDate); ?></span>
                                        </li>
                                <?php } } else { ?>
                                    <li class="notice-item text-center text-muted py-5">No active announcements.</li>
                                <?php } ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>