<?php
session_start();
include('includes/config.php');?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SRMS | Search Result</title>
        
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
        
        <style>
            :root {
                --primary: #38bdf8;
                --glass-bg: rgba(255, 255, 255, 0.03);
                --glass-border: rgba(255, 255, 255, 0.125);
                --text-bright: #f8fafc;
            }

            body {
                font-family: 'Outfit', sans-serif;
                margin: 0;
                overflow: hidden; /* Keeps background clean */
                background: #020617; /* Deepest blue/black */
                height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            /* Animated Abstract Background */
            .bg-animate {
                position: fixed;
                top: 0; left: 0; width: 100%; height: 100%;
                z-index: -1;
                background: radial-gradient(circle at 20% 30%, #1e1b4b 0%, #020617 100%);
            }

            .blob {
                position: absolute;
                width: 500px; height: 500px;
                background: var(--primary);
                filter: blur(120px);
                border-radius: 50%;
                opacity: 0.15;
                animation: move 25s infinite alternate;
            }

            @keyframes move {
                from { transform: translate(-10%, -10%); }
                to { transform: translate(20%, 20%); }
            }

            .search-card {
                background: var(--glass-bg);
                backdrop-filter: blur(20px) saturate(180%);
                -webkit-backdrop-filter: blur(20px) saturate(180%);
                border: 1px solid var(--glass-border);
                border-radius: 30px;
                padding: 45px;
                width: 100%;
                max-width: 440px;
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7);
            }

            .brand-logo {
                width: 70px; height: 70px;
                background: linear-gradient(135deg, var(--primary), #818cf8);
                border-radius: 20px;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 25px;
                box-shadow: 0 10px 20px rgba(56, 189, 248, 0.3);
            }

            .brand-logo i { font-size: 32px; color: #fff; }

            .form-label {
                color: var(--text-bright);
                font-weight: 500;
                font-size: 0.95rem;
                margin-left: 5px;
            }

            /* Dark Form Inputs */
            .form-control, .form-select {
                background: rgba(0, 0, 0, 0.2) !important;
                border: 1px solid var(--glass-border);
                color: #fff !important;
                padding: 14px 18px;
                border-radius: 15px;
                transition: 0.3s;
            }

            .form-control:focus, .form-select:focus {
                background: rgba(0, 0, 0, 0.4) !important;
                border-color: var(--primary);
                box-shadow: 0 0 15px rgba(56, 189, 248, 0.2);
            }

            .form-control::placeholder { color: rgba(255,255,255,0.3); }

            .btn-search {
                background: linear-gradient(135deg, #38bdf8 0%, #6366f1 100%);
                border: none;
                padding: 15px;
                border-radius: 15px;
                font-weight: 700;
                color: #fff;
                width: 100%;
                margin-top: 15px;
                letter-spacing: 0.5px;
                transition: 0.3s;
            }

            .btn-search:hover {
                transform: translateY(-3px);
                box-shadow: 0 10px 20px rgba(99, 102, 241, 0.4);
            }

            .back-link {
                color: rgba(255,255,255,0.5);
                text-decoration: none;
                font-size: 0.9rem;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                margin-top: 30px;
                transition: 0.2s;
            }

            .back-link:hover { color: var(--primary); }

            option { background: #0f172a; color: #fff; }
        </style>
    </head>
    <body>

        <div class="bg-animate">
            <div class="blob"></div>
        </div>

        <div class="search-card">
            <div class="text-center mb-5">
                <div class="brand-logo">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <h3 class="fw-bold text-white mb-2">Secure Access</h3>
                <p style="color: rgba(255,255,255,0.6)">Retrieve your official examination records.</p>
            </div>

            <form action="result.php" method="post">
                <div class="mb-4">
                    <label for="rollid" class="form-label">Registration / Roll ID</label>
                    <input type="text" name="rollid" class="form-control" id="rollid" placeholder="Enter Roll Number" autocomplete="off" required>
                </div>

                <div class="mb-5">
                    <label class="form-label">Academic Class</label>
                    <select name="class" class="form-select" required>
                        <option value="" selected disabled>Select your class</option>
                        <?php 
                        $sql = "SELECT * from tblclasses";
                        $query = $dbh->prepare($sql);
                        $query->execute();
                        $results=$query->fetchAll(PDO::FETCH_OBJ);
                        if($query->rowCount() > 0) {
                            foreach($results as $result) { ?>
                                <option value="<?php echo htmlentities($result->id); ?>">
                                    <?php echo htmlentities($result->ClassName); ?> (Section <?php echo htmlentities($result->Section); ?>)
                                </option>
                        <?php } } ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-search">
                    <i class="bi bi-person-check-fill me-2"></i> VIEW PERFORMANCE
                </button>

                <div class="text-center">
                    <a href="index.php" class="back-link">
                        <i class="bi bi-house-door"></i> Back to Portal Home
                    </a>
                </div>
            </form>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>