<?php
error_reporting(0);
include('includes/config.php'); 
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <title>SRMS | Notice Details</title>
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
        
        <style>
            body {
                font-family: 'Outfit', sans-serif;
                background: #f1f5f9;
                color: #334155;
            }
            .navbar {
                background: #0f172a !important;
                padding: 1rem 0;
            }
            .notice-card {
                background: #ffffff;
                border-radius: 20px;
                border: none;
                box-shadow: 0 10px 25px rgba(0,0,0,0.05);
                padding: 40px;
                margin-top: -50px;
            }
            .page-header {
                background: #1e293b;
                padding: 100px 0 80px;
                color: white;
            }
            .meta-info {
                color: #64748b;
                font-size: 0.9rem;
                display: flex;
                align-items: center;
                gap: 15px;
            }
            .notice-content {
                line-height: 1.8;
                font-size: 1.1rem;
                color: #475569;
                white-space: pre-wrap; /* Preserves line breaks from DB */
            }
            .btn-back {
                border-radius: 50px;
                padding: 10px 25px;
                transition: 0.3s;
            }
            footer { background: #0f172a !important; }
        </style>
    </head>
    <body>
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container">
                <a class="navbar-brand fw-bold" href="index.php">
                    <i class="bi bi-mortarboard-fill me-2 text-info"></i>SRMS
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link px-3" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link px-3" href="find-result.php">Students</a></li>
                        <li class="nav-item"><a class="nav-link px-3" href="admin-login.php">Admin Login</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <header class="page-header text-center">
            <div class="container">
                <h1 class="display-5 fw-bold">Official Announcement</h1>
                <p class="lead opacity-75">Stay updated with the latest campus news</p>
            </div>
        </header>

        <section class="pb-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-9">
                        <div class="notice-card">
                            <?php 
                            $noticeid = intval($_GET['nid']);
                            $sql = "SELECT * from tblnotice where id = :nid";
                            $query = $dbh->prepare($sql);
                            $query->bindParam(':nid', $noticeid, PDO::PARAM_INT);
                            $query->execute();
                            $results = $query->fetchAll(PDO::FETCH_OBJ);

                            if($query->rowCount() > 0) {
                                foreach($results as $result) { ?>
                                    
                                    <h2 class="fw-bold mb-3" style="color: #0f172a;">
                                        <?php echo htmlentities($result->noticeTitle);?>
                                    </h2>

                                    <div class="meta-info mb-4">
                                        <span><i class="bi bi-calendar-event me-2"></i>Posted on: <strong><?php echo htmlentities($result->postingDate);?></strong></span>
                                        <span><i class="bi bi-pin-angle me-2 text-danger"></i>Important Notice</span>
                                    </div>
                                    
                                    <hr class="my-4 opacity-25">

                                    <div class="notice-content">
                                        <?php echo nl2br(htmlentities($result->noticeDetails));?>
                                    </div>

                                    <div class="mt-5 pt-4 border-top">
                                        <a href="index.php" class="btn btn-outline-secondary btn-back">
                                            <i class="bi bi-arrow-left me-2"></i>Back to Home
                                        </a>
                                    </div>

                            <?php } } else { ?>
                                <div class="text-center py-5">
                                    <i class="bi bi-exclamation-triangle display-1 text-warning"></i>
                                    <h4 class="mt-3">Notice Not Found</h4>
                                    <p class="text-muted">The announcement you are looking for might have been removed.</p>
                                    <a href="index.php" class="btn btn-primary mt-3">Return Home</a>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <footer class="py-5">
            <div class="container">
                <p class="m-0 text-center text-white-50 small">
                    &copy; <?php echo date('Y');?> Student Result Management System. All Rights Reserved.
                </p>
            </div>
        </footer>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>