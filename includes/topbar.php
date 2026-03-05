<style>
    /* Topbar Layout */
    .modern-topbar {
        background: #1e293b; /* Matches the sidebar surface */
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 25px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        border-bottom: 1px solid rgba(255,255,255,0.05);
        position: sticky;
        top: 0;
        z-index: 999;
        /* Pushes topbar to the right of the 260px sidebar */
        margin-left: 260px; 
        transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-family: 'Outfit', sans-serif;
    }

    /* Mobile adjustments */
    @media (max-width: 768px) {
        .modern-topbar { margin-left: 0; padding: 0 15px; }
    }

    /* Hide brand text on desktop (since it's in the sidebar), show on mobile */
    .topbar-brand { display: none; color: #f8fafc; font-weight: 800; font-size: 1.3rem; text-decoration: none; letter-spacing: 0.5px; }
    .topbar-brand span { color: #0ea5e9; }
    @media (max-width: 768px) {
        .topbar-brand { display: block; }
    }

    /* Toggle Button Styling */
    .nav-toggle-btn {
        background: transparent;
        border: none;
        color: #94a3b8;
        font-size: 1.4rem;
        cursor: pointer;
        padding: 5px;
        border-radius: 8px;
        transition: all 0.2s;
    }
    .nav-toggle-btn:hover { color: #0ea5e9; background: rgba(255,255,255,0.05); }

    /* Fancy Logout Button */
    .btn-logout {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444 !important;
        border: 1px solid rgba(239, 68, 68, 0.2);
        padding: 8px 18px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }
    .btn-logout:hover {
        background: #ef4444;
        color: #ffffff !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }
</style>

<div class="modern-topbar">
    <div class="d-flex align-items-center gap-3">
        <button class="nav-toggle-btn d-md-none" id="mobile-nav-toggle">
            <i class="fa fa-bars"></i>
        </button>
        
        <a href="dashboard.php" class="topbar-brand">SRMS<span>.</span></a>
    </div>

    <div>
        <a href="logout.php" class="btn-logout">
            <i class="fa fa-power-off"></i> <span class="d-none d-sm-inline">Logout</span>
        </a>
    </div>
</div>

<script>
    // This script connects the topbar button to the sidebar we made earlier
    document.addEventListener('DOMContentLoaded', function() {
        const mobileToggle = document.getElementById('mobile-nav-toggle');
        const sidebar = document.getElementById('left-sidebar');
        
        if(mobileToggle && sidebar) {
            mobileToggle.addEventListener('click', function(e) {
                e.stopPropagation(); // Prevents click from instantly bubbling up
                sidebar.classList.toggle('active');
            });

            // Bonus: clicking anywhere outside the sidebar on mobile closes it
            document.addEventListener('click', function(e) {
                if(window.innerWidth <= 768) {
                    if(!sidebar.contains(e.target) && !mobileToggle.contains(e.target)) {
                        sidebar.classList.remove('active');
                    }
                }
            });
        }
    });
</script>