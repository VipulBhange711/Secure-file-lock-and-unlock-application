// Modal Control Functions
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            const content = modal.querySelector('.modal-content');
            if (content) {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }
        }, 10);
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        const content = modal.querySelector('.modal-content');
        if (content) {
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
        }
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 300);
    }
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('bg-opacity-50')) {
        const modalId = event.target.id;
        closeModal(modalId);
    }
};

// Sidebar Toggle Logic (for mobile/desktop)
document.addEventListener('DOMContentLoaded', () => {
    const sidebarToggle = document.querySelector('header button.lg\\:hidden');
    const sidebar = document.querySelector('aside');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            sidebar.classList.toggle('-translate-x-full');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth < 1024 && !sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                sidebar.classList.add('-translate-x-full');
            }
        });
    }

    // Initialize Charts if on Dashboard or Analytics page
    initDashboardCharts();
    initAnalyticsCharts();
});

// Chart Initialization Functions
function getNestedValue(obj, path, fallbackValue) {
    try {
        const parts = String(path).split('.');
        let current = obj;
        for (const part of parts) {
            if (!current || typeof current !== 'object' || !(part in current)) {
                return fallbackValue;
            }
            current = current[part];
        }
        return current ?? fallbackValue;
    } catch (e) {
        return fallbackValue;
    }
}

function ensureArray(value, fallbackValue) {
    if (Array.isArray(value)) {
        return value;
    }
    return fallbackValue;
}

function buildColors(count, palette) {
    const colors = [];
    for (let i = 0; i < count; i++) {
        colors.push(palette[i % palette.length]);
    }
    return colors;
}

function initDashboardCharts() {
    if (typeof Chart === 'undefined') {
        return;
    }

    const chartData = window.__CHART_DATA__ || {};

    const fileOpsLabels = ensureArray(getNestedValue(chartData, 'dashboard.fileOps.labels', null), ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun']);
    const fileOpsLocks = ensureArray(getNestedValue(chartData, 'dashboard.fileOps.locks', null), [65, 59, 80, 81, 56, 55]);
    const fileOpsUnlocks = ensureArray(getNestedValue(chartData, 'dashboard.fileOps.unlocks', null), [28, 48, 40, 19, 86, 27]);

    const fileOpsCtx = document.getElementById('fileOpsChart');
    if (fileOpsCtx) {
        new Chart(fileOpsCtx, {
            type: 'line',
            data: {
                labels: fileOpsLabels,
                datasets: [{
                    label: 'File Locks',
                    data: fileOpsLocks,
                    borderColor: 'rgb(99, 102, 241)',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    fill: true,
                    tension: 0.4
                }, {
                    label: 'File Unlocks',
                    data: fileOpsUnlocks,
                    borderColor: 'rgb(16, 185, 129)',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }

    const accessLabels = ensureArray(getNestedValue(chartData, 'dashboard.accessLevels.labels', null), ['Active', 'Idle', 'Inactive']);
    const accessData = ensureArray(getNestedValue(chartData, 'dashboard.accessLevels.data', null), [300, 50, 100]);
    const accessPalette = [
        'rgb(99, 102, 241)',
        'rgb(59, 130, 246)',
        'rgb(16, 185, 129)',
        'rgb(245, 158, 11)',
        'rgb(239, 68, 68)',
        'rgb(148, 163, 184)'
    ];

    const userActivityCtx = document.getElementById('userActivityChart');
    if (userActivityCtx) {
        new Chart(userActivityCtx, {
            type: 'doughnut',
            data: {
                labels: accessLabels,
                datasets: [{
                    data: accessData,
                    backgroundColor: buildColors(accessLabels.length, accessPalette)
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
}

function initAnalyticsCharts() {
    if (typeof Chart === 'undefined') {
        return;
    }

    const chartData = window.__CHART_DATA__ || {};

    const monthlyLabels = ensureArray(getNestedValue(chartData, 'analytics.monthlyActivity.labels', null), ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun']);
    const monthlyData = ensureArray(getNestedValue(chartData, 'analytics.monthlyActivity.data', null), [1200, 1900, 3000, 5000, 2300, 3400]);

    const monthlyActivityCtx = document.getElementById('monthlyActivityChart');
    if (monthlyActivityCtx) {
        new Chart(monthlyActivityCtx, {
            type: 'bar',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'Activity Volume',
                    data: monthlyData,
                    backgroundColor: 'rgba(99, 102, 241, 0.8)',
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }

    const fileTypeLabels = ensureArray(getNestedValue(chartData, 'analytics.fileTypes.labels', null), ['PDF', 'DOCX', 'XLSX', 'Images', 'Others']);
    const fileTypeData = ensureArray(getNestedValue(chartData, 'analytics.fileTypes.data', null), [45, 25, 15, 10, 5]);
    const fileTypePalette = ['#ef4444', '#3b82f6', '#10b981', '#f59e0b', '#6366f1', '#94a3b8', '#0ea5e9', '#a855f7'];

    const fileTypeCtx = document.getElementById('fileTypeChart');
    if (fileTypeCtx) {
        new Chart(fileTypeCtx, {
            type: 'pie',
            data: {
                labels: fileTypeLabels,
                datasets: [{
                    data: fileTypeData,
                    backgroundColor: buildColors(fileTypeLabels.length, fileTypePalette)
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }

    const loginLabels = ensureArray(getNestedValue(chartData, 'analytics.loginRadar.labels', null), ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']);
    const loginSuccessData = ensureArray(getNestedValue(chartData, 'analytics.loginRadar.success', null), [65, 59, 90, 81, 56, 55, 40]);
    const loginFailureData = ensureArray(getNestedValue(chartData, 'analytics.loginRadar.failure', null), [5, 10, 2, 8, 15, 3, 1]);

    const loginSuccessCtx = document.getElementById('loginSuccessChart');
    if (loginSuccessCtx) {
        new Chart(loginSuccessCtx, {
            type: 'radar',
            data: {
                labels: loginLabels,
                datasets: [{
                    label: 'Success',
                    data: loginSuccessData,
                    borderColor: 'rgb(16, 185, 129)',
                    backgroundColor: 'rgba(16, 185, 129, 0.2)'
                }, {
                    label: 'Failure',
                    data: loginFailureData,
                    borderColor: 'rgb(239, 68, 68)',
                    backgroundColor: 'rgba(239, 68, 68, 0.2)'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
}
