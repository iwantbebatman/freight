/**
 * HR Dashboard - JavaScript Functionality
 * Handles interactive elements such as menu toggles, charts, and sidebar navigation
 */

// ===========================
// Sidebar Menu Toggle
// ===========================

/**
 * Toggle submenu visibility
 * @param {Event} event - The click event
 */
function toggleMenu(event) {
    event.preventDefault();
    const parentLink = event.currentTarget;
    const submenu = parentLink.nextElementSibling;
    const chevron = parentLink.querySelector('i:last-child');

    // Close other open menus
    document.querySelectorAll('.menu-parent-link').forEach(link => {
        if (link !== parentLink && link.classList.contains('expanded')) {
            link.classList.remove('expanded');
            link.nextElementSibling.classList.remove('expanded');
            const otherChevron = link.querySelector('i:last-child');
            if (otherChevron) {
                otherChevron.style.transform = 'rotate(0deg)';
            }
        }
    });

    // Toggle current menu
    parentLink.classList.toggle('expanded');
    submenu.classList.toggle('expanded');
    if (chevron) {
        chevron.style.transform = parentLink.classList.contains('expanded') ? 'rotate(180deg)' : 'rotate(0deg)';
    }
}

/**
 * Set active menu item
 * @param {Event} event - The click event
 */
function setActive(event) {
    event.preventDefault();
    
    // Remove active class from all menu links
    document.querySelectorAll('.menu-link').forEach(link => {
        link.classList.remove('active');
    });
    
    // Add active class to clicked link
    event.currentTarget.classList.add('active');
    
    // Close mobile sidebar on link click
    const sidebar = document.getElementById('sidebar');
    const menuToggle = document.getElementById('menuToggle');
    if (window.innerWidth <= 768 && menuToggle.style.display === 'flex') {
        sidebar.classList.remove('active');
    }
}

// ===========================
// Mobile Menu Toggle
// ===========================

document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    
    if (menuToggle) {
        menuToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });
    }
    
    // Close sidebar when clicking outside
    document.addEventListener('click', (event) => {
        if (window.innerWidth <= 768) {
            if (!sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
                sidebar.classList.remove('active');
            }
        }
    });
});

// ===========================
// Responsive Menu Toggle
// ===========================

/**
 * Check if responsive behavior should be enabled
 */
function checkResponsive() {
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    
    if (menuToggle) {
        if (window.innerWidth <= 768) {
            menuToggle.style.display = 'flex';
        } else {
            menuToggle.style.display = 'none';
            if (sidebar) {
                sidebar.classList.remove('active');
            }
        }
    }
}

window.addEventListener('resize', checkResponsive);
window.addEventListener('load', checkResponsive);

// ===========================
// Chart Initialization
// ===========================

/**
 * Initialize the enrollment statistics chart
 */
function initChart() {
    const chartElement = document.getElementById('enrollmentChart');
    
    if (!chartElement) {
        console.warn('Chart element not found');
        return;
    }

    const ctx = chartElement.getContext('2d');
    
    // Create gradients
    const gradient1 = ctx.createLinearGradient(0, 0, 0, 400);
    gradient1.addColorStop(0, 'rgba(80, 227, 194, 0.4)');
    gradient1.addColorStop(1, 'rgba(80, 227, 194, 0.01)');

    const gradient2 = ctx.createLinearGradient(0, 0, 0, 400);
    gradient2.addColorStop(0, 'rgba(92, 184, 255, 0.3)');
    gradient2.addColorStop(1, 'rgba(92, 184, 255, 0.01)');

    // Destroy existing chart if it exists
    if (window.enrollmentChart instanceof Chart) {
        window.enrollmentChart.destroy();
    }

    // Create new chart
    window.enrollmentChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [
                {
                    label: 'Hires',
                    data: [45, 38, 52, 48, 65, 55, 70, 68, 78, 75, 82, 88],
                    backgroundColor: '#4A90E2',
                    borderRadius: 8,
                    borderSkipped: false,
                    borderColor: '#4A90E2',
                    borderWidth: 0,
                    barThickness: 'flex',
                    maxBarThickness: 30,
                },
                {
                    label: 'Separations',
                    data: [12, 15, 10, 14, 8, 11, 9, 13, 7, 10, 6, 8],
                    backgroundColor: '#5CB8FF',
                    borderRadius: 8,
                    borderSkipped: false,
                    borderColor: '#5CB8FF',
                    borderWidth: 0,
                    barThickness: 'flex',
                    maxBarThickness: 30,
                },
                {
                    label: 'Target',
                    data: [50, 50, 50, 50, 50, 50, 50, 50, 50, 50, 50, 50],
                    borderColor: '#50E3C2',
                    borderWidth: 3,
                    type: 'line',
                    tension: 0.4,
                    fill: true,
                    backgroundColor: gradient1,
                    borderDash: [5, 5],
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#50E3C2',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    yAxisID: 'y',
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                intersect: false,
                mode: 'index'
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    align: 'end',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: {
                            weight: '600',
                            size: 13
                        },
                        color: '#333',
                        boxWidth: 8,
                        boxHeight: 8,
                    }
                },
                filler: {
                    propagate: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)',
                        drawBorder: false,
                        lineWidth: 1
                    },
                    ticks: {
                        font: {
                            size: 12
                        },
                        color: '#666',
                        padding: 10
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            size: 12
                        },
                        color: '#666'
                    }
                }
            }
        }
    });
}

// ===========================
// Search Functionality
// ===========================

/**
 * Initialize search functionality
 */
function initSearch() {
    const searchInput = document.getElementById('searchInput');
    
    if (searchInput) {
        searchInput.addEventListener('keyup', (event) => {
            const searchTerm = event.target.value.toLowerCase();
            const tableRows = document.querySelectorAll('table tbody tr');
            
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }
}

// ===========================
// Page Load Initialization
// ===========================

document.addEventListener('DOMContentLoaded', () => {
    // Initialize chart
    try {
        initChart();
    } catch (error) {
        console.error('Error initializing chart:', error);
    }
    
    // Initialize search
    try {
        initSearch();
    } catch (error) {
        console.error('Error initializing search:', error);
    }
});

// ===========================
// Utility Functions
// ===========================

/**
 * Format date to readable format
 * @param {string} dateString - Date string
 * @returns {string} Formatted date
 */
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('en-US', options);
}

/**
 * Get initials from name
 * @param {string} name - Full name
 * @returns {string} Initials
 */
function getInitials(name) {
    return name
        .split(' ')
        .map(word => word[0])
        .join('')
        .toUpperCase()
        .slice(0, 2);
}

/**
 * Debounce function
 * @param {Function} func - Function to debounce
 * @param {number} delay - Delay in milliseconds
 * @returns {Function} Debounced function
 */
function debounce(func, delay) {
    let timeoutId;
    return function (...args) {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => func.apply(this, args), delay);
    };
}

/**
 * Show notification
 * @param {string} message - Message to display
 * @param {string} type - Type of notification (success, error, warning, info)
 */
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background-color: ${getNotificationColor(type)};
        color: white;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        z-index: 2000;
        animation: slideIn 0.3s ease-out;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-in';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

/**
 * Get notification color based on type
 * @param {string} type - Type of notification
 * @returns {string} Color value
 */
function getNotificationColor(type) {
    const colors = {
        success: '#2e7d32',
        error: '#c62828',
        warning: '#f57c00',
        info: '#4A90E2'
    };
    return colors[type] || colors.info;
}

// ===========================
// Event Listeners
// ===========================

// Handle table row clicks
document.addEventListener('click', (event) => {
    const tableRow = event.target.closest('table tbody tr');
    if (tableRow) {
        tableRow.style.backgroundColor = '#e8f4f8';
        setTimeout(() => {
            tableRow.style.backgroundColor = '';
        }, 200);
    }
});

// ===========================
// Export Functions (if needed)
// ===========================

/**
 * Export table data to CSV
 * @param {string} filename - Output filename
 */
function exportTableToCSV(filename = 'export.csv') {
    const table = document.querySelector('table');
    if (!table) return;
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const csvRow = [];
        cols.forEach(col => {
            csvRow.push('"' + col.textContent + '"');
        });
        csv.push(csvRow.join(','));
    });
    
    downloadCSV(csv.join('\n'), filename);
}

/**
 * Download CSV file
 * @param {string} csv - CSV content
 * @param {string} filename - Output filename
 */
function downloadCSV(csv, filename) {
    const csvFile = new Blob([csv], { type: 'text/csv' });
    const downloadLink = document.createElement('a');
    downloadLink.href = URL.createObjectURL(csvFile);
    downloadLink.download = filename;
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}

// Console log for debugging (remove in production)
console.log('HR Dashboard JavaScript loaded successfully');
