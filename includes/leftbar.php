<style>
    /* You can move this to your main CSS file later, but it works fine here for now */
    .modern-sidebar {
        background: #1e293b; /* Matches our dark surface variable */
        width: 260px;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        overflow-y: auto;
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-right: 1px solid rgba(255,255,255,0.05);
        z-index: 1000;
        font-family: 'Outfit', sans-serif;
    }
    
    /* Auto-hides on mobile */
    @media (max-width: 768px) {
        .modern-sidebar {
            transform: translateX(-100%);
        }
        /* When we add the toggle button to your header, it will add this class */
        .modern-sidebar.active {
            transform: translateX(0);
        }
    }

    /* Custom Scrollbar for sidebar */
    .modern-sidebar::-webkit-scrollbar { width: 4px; }
    .modern-sidebar::-webkit-scrollbar-thumb { background: #0ea5e9; border-radius: 4px; }

    .modern-sidebar .user-info { 
        padding: 30px 20px 20px; 
        text-align: center; 
        border-bottom: 1px solid rgba(255,255,255,0.05); 
    }
    /* Swapped the boring grey placeholder for a dynamic initial avatar */
    .modern-sidebar .profile-img { 
        width: 70px; height: 70px; 
        border-radius: 50%; 
        border: 2px solid #0ea5e9; 
        padding: 3px; 
        margin-bottom: 10px; 
    }
    .modern-sidebar h6 { color: #f8fafc; font-weight: 600; margin: 0; font-size: 1.1rem;}
    .modern-sidebar small { color: #94a3b8; }
    
    .side-nav { list-style: none; padding: 20px 0; margin: 0; }
    .nav-header { 
        padding: 15px 20px 10px; 
        color: #64748b; 
        font-size: 0.75rem; 
        text-transform: uppercase; 
        font-weight: 700; 
        letter-spacing: 1px; 
    }
    .side-nav a {
        display: flex; align-items: center; 
        padding: 12px 20px; 
        color: #cbd5e1; 
        text-decoration: none; 
        font-weight: 500; 
        transition: all 0.2s;
        border-left: 3px solid transparent;
    }
    .side-nav a:hover, .side-nav a[aria-expanded="true"] {
        background: rgba(14, 165, 233, 0.1); 
        color: #0ea5e9; 
        border-left: 3px solid #0ea5e9;
    }
    .side-nav i:first-child { width: 30px; font-size: 1.1rem; text-align: center; }
    .side-nav .arrow { margin-left: auto; transition: transform 0.2s; font-size: 0.9rem;}
    .side-nav a[aria-expanded="true"] .arrow { transform: rotate(90deg); }
    
    .child-nav { list-style: none; padding: 0; background: rgba(0,0,0,0.15); margin: 0; }
    .child-nav a { 
        padding: 10px 20px 10px 50px; 
        font-size: 0.9rem; 
        border-left: none !important; 
    }
    .child-nav a:hover { background: rgba(255,255,255,0.02); }
</style>

<div class="modern-sidebar" id="left-sidebar">
    <div class="user-info">
        <img src="https://ui-avatars.com/api/?name=Admin&background=0ea5e9&color=fff&bold=true" alt="Admin" class="profile-img">
        <h6 class="title">Admin Portal</h6>
        <small class="info">Super Administrator</small>
    </div>

    <ul class="side-nav">
        <li class="nav-header">Main</li>
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a></li>

        <li class="nav-header">Academics</li>
        
        <li>
            <a data-bs-toggle="collapse" href="#classesMenu" role="button" aria-expanded="false">
                <i class="fa fa-bank"></i> <span>Student Classes</span> <i class="fa fa-angle-right arrow"></i>
            </a>
            <div class="collapse" id="classesMenu">
                <ul class="child-nav">
                    <li><a href="create-class.php"><i class="fa fa-plus-circle"></i> Create Class</a></li>
                    <li><a href="manage-classes.php"><i class="fa fa-sliders"></i> Manage Classes</a></li>
                </ul>
            </div>
        </li>

        <li>
            <a data-bs-toggle="collapse" href="#subjectsMenu" role="button" aria-expanded="false">
                <i class="fa fa-book"></i> <span>Subjects</span> <i class="fa fa-angle-right arrow"></i>
            </a>
            <div class="collapse" id="subjectsMenu">
                <ul class="child-nav">
                    <li><a href="create-subject.php"><i class="fa fa-plus-circle"></i> Create Subject</a></li>
                    <li><a href="manage-subjects.php"><i class="fa fa-sliders"></i> Manage Subjects</a></li>
                    <li><a href="add-subjectcombination.php"><i class="fa fa-link"></i> Add Combination</a></li>
                    <li><a href="manage-subjectcombination.php"><i class="fa fa-cogs"></i> Manage Combination</a></li>
                </ul>
            </div>
        </li>

        <li class="nav-header">Users & Data</li>

        <li>
            <a data-bs-toggle="collapse" href="#studentsMenu" role="button" aria-expanded="false">
                <i class="fa fa-users"></i> <span>Students</span> <i class="fa fa-angle-right arrow"></i>
            </a>
            <div class="collapse" id="studentsMenu">
                <ul class="child-nav">
                    <li><a href="add-students.php"><i class="fa fa-user-plus"></i> Add Students</a></li>
                    <li><a href="manage-students.php"><i class="fa fa-sliders"></i> Manage Students</a></li>
                </ul>
            </div>
        </li>

        <li>
            <a data-bs-toggle="collapse" href="#resultsMenu" role="button" aria-expanded="false">
                <i class="fa fa-graduation-cap"></i> <span>Results</span> <i class="fa fa-angle-right arrow"></i>
            </a>
            <div class="collapse" id="resultsMenu">
                <ul class="child-nav">
                    <li><a href="add-result.php"><i class="fa fa-plus-circle"></i> Add Result</a></li>
                    <li><a href="manage-results.php"><i class="fa fa-sliders"></i> Manage Results</a></li>
                </ul>
            </div>
        </li>

        <li>
            <a data-bs-toggle="collapse" href="#noticesMenu" role="button" aria-expanded="false">
                <i class="fa fa-bell"></i> <span>Notices</span> <i class="fa fa-angle-right arrow"></i>
            </a>
            <div class="collapse" id="noticesMenu">
                <ul class="child-nav">
                    <li><a href="add-notice.php"><i class="fa fa-plus-circle"></i> Add Notice</a></li>
                    <li><a href="manage-notices.php"><i class="fa fa-sliders"></i> Manage Notices</a></li>
                </ul>
            </div>
        </li>

        <li class="nav-header">Settings</li>
        <li><a href="change-password.php"><i class="fa fa-key"></i> <span>Change Password</span></a></li>
    </ul>
</div>