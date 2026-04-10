/* 
 * AEI Digital Campus - JavaScript Utilities
 * Client-side validation and interactions
 */

// Form validation functions
function validateLogin() {
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    
    if (!email || !password) {
        alert('Please fill in all fields');
        return false;
    }
    
    if (!validateEmail(email)) {
        alert('Please enter a valid email address');
        return false;
    }
    
    return true;
}

function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// File upload validation
function validateFileUpload(input, allowedTypes, maxSize) {
    const file = input.files[0];
    
    if (!file) {
        return true; // Let server handle required validation
    }
    
    // Check file size (in bytes)
    if (file.size > maxSize) {
        alert('File size should not exceed ' + (maxSize / 1024 / 1024) + ' MB');
        input.value = '';
        return false;
    }
    
    // Check file type
    if (allowedTypes && !allowedTypes.includes(file.type)) {
        alert('Invalid file type. Allowed types: ' + allowedTypes.join(', '));
        input.value = '';
        return false;
    }
    
    return true;
}

// Confirm delete action
function confirmDelete(message) {
    return confirm(message || 'Are you sure you want to delete this item?');
}

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 300);
        }, 5000);
    });
    
    // Add active class to current sidebar menu
    const currentPage = window.location.pathname.split('/').pop();
    const sidebarLinks = document.querySelectorAll('.sidebar-menu a');
    
    sidebarLinks.forEach(function(link) {
        if (link.getAttribute('href') === currentPage) {
            link.classList.add('active');
        }
    });
});

// Table row highlight on hover
function setupTableHighlight() {
    const rows = document.querySelectorAll('table tbody tr');
    
    rows.forEach(function(row) {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#f5f5f5';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
        });
    });
}

// Initialize on page load
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', setupTableHighlight);
} else {
    setupTableHighlight();
}

// Print function for reports
function printReport() {
    window.print();
}

// Download helper
function downloadFile(url, filename) {
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    link.click();
}

// Format date
function formatDate(dateString) {
    const date = new Date(dateString);
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return date.toLocaleDateString('en-IN', options);
}

// Calculate attendance percentage
function calculateAttendance(present, total) {
    if (total === 0) return 0;
    return ((present / total) * 100).toFixed(2);
}

// Grade calculator based on marks
function calculateGrade(marks) {
    if (marks >= 90) return 'O';
    if (marks >= 80) return 'A+';
    if (marks >= 70) return 'A';
    if (marks >= 60) return 'B';
    if (marks >= 50) return 'C';
    if (marks >= 40) return 'D';
    return 'F';
}

// Modal functions (if needed)
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'block';
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'none';
    }
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
};
