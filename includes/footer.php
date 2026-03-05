<style>
    /* Footer Container - Fixed the double margin issue! */
    .modern-footer {
        background: transparent;
        color: var(--text-muted, #94a3b8);
        padding: 20px 0 0 0; 
        border-top: 1px solid var(--border-subtle, rgba(255,255,255,0.05));
        margin-top: auto; /* Pushes it to the absolute bottom of the container */
        font-family: 'Outfit', sans-serif;
        font-size: 0.9rem;
        width: 100%;
    }
    
    .footer-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
    }

    .modern-footer span.brand { 
        color: var(--accent, #0ea5e9); 
        font-weight: 700; 
        letter-spacing: 0.5px;
    }

    /* Social & Quick Links */
    .footer-links {
        display: flex;
        align-items: center;
        gap: 20px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .footer-links a {
        color: var(--text-muted, #94a3b8);
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    /* Make the social icons a bit bigger */
    .social-icon {
        font-size: 1.2rem;
    }

    .footer-links a:hover {
        color: var(--accent, #0ea5e9);
        transform: translateY(-2px);
        display: inline-block;
    }

    /* Mobile Responsive Stacking */
    @media (max-width: 768px) {
        .footer-content {
            flex-direction: column;
            text-align: center;
            gap: 15px;
        }
        .footer-links {
            justify-content: center;
            flex-wrap: wrap;
        }
    }
</style>

<footer class="modern-footer mt-5">
    <div class="footer-content">
        <div class="copyright">
            &copy; <?php echo date('Y'); ?> <span class="brand">SRMS.</span> Managed by Kamal Subedi.
        </div>
        
        <ul class="footer-links">
            <li><a href="https://github.com/yourusername" target="_blank" class="social-icon" title="GitHub"><i class="bi bi-github"></i></a></li>
            <li><a href="https://instagram.com/yourusername" target="_blank" class="social-icon" title="Instagram"><i class="bi bi-instagram"></i></a></li>
            
            <li><a href="dashboard.php" style="font-size: 0.9rem;">Dashboard</a></li>
            <li><span style="font-size: 0.9rem; color: #475569;">v2.0</span></li>
        </ul>
    </div>
</footer>