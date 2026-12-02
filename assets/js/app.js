document.addEventListener('DOMContentLoaded', function() {
    // Scroll Reveal Animation
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    const revealElements = document.querySelectorAll('.reveal');
    revealElements.forEach(el => observer.observe(el));

    // Smooth Scroll for Anchor Links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
});

// Sidebar Toggle Functionality
document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarMenu = document.getElementById('sidebarMenu');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    
    if (!sidebarToggle || !sidebarMenu || !sidebarOverlay) return;
    
    // Toggle sidebar on button click
    sidebarToggle.addEventListener('click', function(e) {
        e.stopPropagation();
        toggleSidebar();
    });
    
    // Close sidebar when clicking overlay
    sidebarOverlay.addEventListener('click', function() {
        closeSidebar();
    });
    
    // Close sidebar when clicking a link (optional, improves UX)
    const sidebarLinks = sidebarMenu.querySelectorAll('a');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function() {
            // Only close if not a special link (like notifications)
            if (!this.id || this.id !== 'notifLink') {
                closeSidebar();
            }
        });
    });
    
    // Close sidebar on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && sidebarMenu.classList.contains('open')) {
            closeSidebar();
        }
    });
    
    function toggleSidebar() {
        const isOpen = sidebarMenu.classList.contains('open');
        if (isOpen) {
            closeSidebar();
        } else {
            openSidebar();
        }
    }
    
    function openSidebar() {
        sidebarMenu.classList.add('open');
        sidebarOverlay.classList.add('open');
        sidebarToggle.classList.add('active');
        document.body.style.overflow = 'hidden'; // Prevent scrolling
    }
    
    function closeSidebar() {
        sidebarMenu.classList.remove('open');
        sidebarOverlay.classList.remove('open');
        sidebarToggle.classList.remove('active');
        document.body.style.overflow = ''; // Restore scrolling
    }
});

// Global Registration Functions
function showForm(type) {
    // Hide selector
    const selector = document.getElementById('role-selector');
    if(selector) selector.style.display = 'none';
    
    // Hide both forms first
    const formP = document.getElementById('form-patient');
    const formM = document.getElementById('form-medecin');
    
    if(formP) formP.style.display = 'none';
    if(formM) formM.style.display = 'none';
    
    // Show selected
    if (type === 'patient' && formP) {
        formP.style.display = 'block';
    } else if (formM) {
        formM.style.display = 'block';
    }
}

function showSelector() {
    // Hide forms
    const formP = document.getElementById('form-patient');
    const formM = document.getElementById('form-medecin');
    
    if(formP) formP.style.display = 'none';
    if(formM) formM.style.display = 'none';
    
    // Show selector
    const selector = document.getElementById('role-selector');
    if(selector) selector.style.display = 'grid';
}
/* ... existing code ... */

// Toast Notifications System
const Toast = {
    container: null,
    
    init() {
        if (!document.getElementById('toast-container')) {
            this.container = document.createElement('div');
            this.container.id = 'toast-container';
            document.body.appendChild(this.container);
        } else {
            this.container = document.getElementById('toast-container');
        }
    },
    
    show(message, type = 'info') {
        if (!this.container) this.init();
        
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        
        // Icon selection
        let icon = 'info-circle';
        if (type === 'success') icon = 'check-circle';
        if (type === 'error') icon = 'exclamation-circle';
        
        toast.innerHTML = `
            <i class="fas fa-${icon}"></i>
            <span>${message}</span>
        `;
        
        this.container.appendChild(toast);
        
        // Remove after 3s
        setTimeout(() => {
            toast.style.animation = 'fadeOutRight 0.3s ease-in forwards';
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }
};

// Global Loader Helpers
function showLoader(btn) {
    if (!btn) return;
    btn.dataset.originalText = btn.innerHTML;
    btn.classList.add('loading');
}

function hideLoader(btn) {
    if (!btn) return;
    btn.classList.remove('loading');
}

// Intercept Links for Loading State (Optional Polish)
document.addEventListener('click', function(e) {
    const btn = e.target.closest('.btn-loading'); // Use specific class for auto-loader
    if (btn) {
        showLoader(btn);
    }
});
