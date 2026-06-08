import * as bootstrap from 'bootstrap';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import {
    Chart,
    ArcElement,
    BarController,
    BarElement,
    CategoryScale,
    DoughnutController,
    Filler,
    Legend,
    LinearScale,
    LineController,
    LineElement,
    PointElement,
    Tooltip,
} from 'chart.js';

Chart.register(ArcElement, BarController, BarElement, CategoryScale, DoughnutController, Filler, Legend, LinearScale, LineController, LineElement, PointElement, Tooltip);

window.bootstrap = bootstrap;
window.L = L;

const colors = {
    primary: '#635bff',
    accent: '#14b8a6',
    success: '#25b99a',
    warning: '#e7a84f',
    muted: '#dfe8f4',
};

const baseChartOptions = {
    maintainAspectRatio: false,
    plugins: {
        legend: {
            labels: {
                boxWidth: 10,
                usePointStyle: true,
            },
        },
    },
    scales: {
        y: {
            beginAtZero: true,
            grid: {
                color: 'rgba(107, 122, 138, .16)',
            },
        },
        x: {
            grid: {
                display: false,
            },
        },
    },
};

const renderChart = (id, config) => {
    const element = document.getElementById(id);

    if (element) {
        new Chart(element, config);
    }
};

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((element) => {
        new bootstrap.Tooltip(element);
    });

    document.querySelectorAll('.toast').forEach((element) => {
        new bootstrap.Toast(element);
    });

    const sidebarToggle = document.getElementById('sidebarToggle');
    const root = document.documentElement;
    const sidebarColorPicker = document.getElementById('sidebarColorPicker');
    const resetSidebarColor = document.getElementById('resetSidebarColor');
    const sidebarColorButtons = document.querySelectorAll('[data-sidebar-color]');
    const defaultSidebarColor = '#111827';

    localStorage.removeItem('sidebar:compact');

    requestAnimationFrame(() => {
        root.classList.add('sidebar-ready');
    });

    sidebarToggle?.addEventListener('click', () => {
        const isCollapsed = root.classList.toggle('sidebar-collapsed');
        localStorage.setItem('sidebar:collapsed', String(isCollapsed));
    });

    const setSidebarColor = (color) => {
        root.style.setProperty('--app-sidebar', color);
        localStorage.setItem('sidebar:color', color);

        if (sidebarColorPicker) {
            sidebarColorPicker.value = color;
        }

        sidebarColorButtons.forEach((button) => {
            button.classList.toggle('active', button.dataset.sidebarColor.toLowerCase() === color.toLowerCase());
        });
    };

    const savedSidebarColor = localStorage.getItem('sidebar:color') || defaultSidebarColor;

    setSidebarColor(savedSidebarColor);

    sidebarColorPicker?.addEventListener('input', (event) => {
        setSidebarColor(event.target.value);
    });

    sidebarColorButtons.forEach((button) => {
        button.addEventListener('click', () => {
            setSidebarColor(button.dataset.sidebarColor);
        });
    });

    resetSidebarColor?.addEventListener('click', () => {
        setSidebarColor(defaultSidebarColor);
    });

    const iconGrid = document.getElementById('iconGrid');
    const iconSearch = document.getElementById('iconSearch');
    const iconCategory = document.getElementById('iconCategory');
    const iconSizePreview = document.getElementById('iconSizePreview');
    const iconEmptyState = document.getElementById('iconEmptyState');

    const filterIcons = () => {
        if (!iconGrid) {
            return;
        }

        const keyword = iconSearch?.value.toLowerCase().trim() ?? '';
        const category = iconCategory?.value ?? 'all';
        let visibleCount = 0;

        iconGrid.querySelectorAll('[data-icon-name]').forEach((item) => {
            const matchesKeyword = item.dataset.iconName.includes(keyword) || item.dataset.iconClass.includes(keyword);
            const matchesCategory = category === 'all' || item.dataset.iconCategory === category;
            const isVisible = matchesKeyword && matchesCategory;

            item.classList.toggle('d-none', !isVisible);
            visibleCount += isVisible ? 1 : 0;
        });

        iconEmptyState?.classList.toggle('d-none', visibleCount > 0);
    };

    iconSearch?.addEventListener('input', filterIcons);
    iconCategory?.addEventListener('change', filterIcons);
    iconSizePreview?.addEventListener('change', () => {
        iconGrid?.classList.remove('icon-preview-large', 'icon-preview-xlarge');

        if (iconSizePreview.value !== 'normal') {
            iconGrid?.classList.add(`icon-preview-${iconSizePreview.value}`);
        }
    });

    document.querySelectorAll('[data-copy-icon]').forEach((button) => {
        button.addEventListener('click', async () => {
            const iconClass = button.dataset.iconClass;

            try {
                await navigator.clipboard.writeText(iconClass);
            } catch {
                const textarea = document.createElement('textarea');
                textarea.value = iconClass;
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                textarea.remove();
            }

            const toastElement = document.getElementById('iconCopyToast');

            if (toastElement) {
                bootstrap.Toast.getOrCreateInstance(toastElement).show();
            }
        });
    });

    renderChart('dashboardRevenueChart', {
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
            datasets: [
                {
                    type: 'line',
                    label: 'Revenue',
                    data: [18, 24, 21, 32, 38, 45, 52],
                    borderColor: colors.primary,
                    backgroundColor: 'rgba(99, 91, 255, .12)',
                    fill: true,
                    tension: .4,
                },
                {
                    type: 'bar',
                    label: 'Orders',
                    data: [12, 18, 15, 24, 29, 34, 39],
                    backgroundColor: 'rgba(20, 184, 166, .2)',
                    borderRadius: 8,
                },
            ],
        },
        options: baseChartOptions,
    });

    renderChart('trafficSourceChart', {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
            datasets: [
                { label: 'Organic', data: [42, 48, 52, 61, 58, 68, 74], borderColor: colors.primary, backgroundColor: 'rgba(99, 91, 255, .12)', fill: true, tension: .4 },
                { label: 'Referral', data: [22, 28, 31, 35, 37, 42, 46], borderColor: colors.accent, backgroundColor: 'rgba(20, 184, 166, .1)', fill: true, tension: .4 },
            ],
        },
        options: baseChartOptions,
    });

    renderChart('ecommerceChart', {
        type: 'bar',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            datasets: [
                { label: 'Orders', data: [42, 58, 49, 74, 82, 96, 88], backgroundColor: 'rgba(99, 91, 255, .62)', borderRadius: 8 },
                { label: 'Refunds', data: [4, 6, 3, 7, 5, 8, 4], backgroundColor: 'rgba(239, 123, 138, .3)', borderRadius: 8 },
            ],
        },
        options: baseChartOptions,
    });

    renderChart('chartLine', {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{ label: 'Revenue', data: [22, 31, 28, 44, 49, 57], borderColor: colors.primary, backgroundColor: 'rgba(99, 91, 255, .12)', fill: true, tension: .4 }],
        },
        options: baseChartOptions,
    });

    renderChart('chartBar', {
        type: 'bar',
        data: {
            labels: ['Jakarta', 'Bandung', 'Surabaya', 'Medan', 'Makassar'],
            datasets: [{ label: 'Sales', data: [72, 48, 56, 34, 29], backgroundColor: [colors.primary, colors.accent, colors.success, colors.warning, colors.muted], borderRadius: 8 }],
        },
        options: baseChartOptions,
    });

    renderChart('chartDoughnut', {
        type: 'doughnut',
        data: {
            labels: ['Starter', 'Growth', 'Enterprise'],
            datasets: [{ data: [42, 36, 22], backgroundColor: [colors.primary, colors.accent, colors.success], borderWidth: 0 }],
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 10,
                        usePointStyle: true,
                    },
                },
            },
        },
    });
});
