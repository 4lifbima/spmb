import './bootstrap';

import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import { Calendar } from '@fullcalendar/core';
import dayGridPlugin from '@fullcalendar/daygrid';
import interactionPlugin from '@fullcalendar/interaction';
import listPlugin from '@fullcalendar/list';
import timeGridPlugin from '@fullcalendar/timegrid';

window.Alpine = Alpine;

Alpine.start();

const chartDefaults = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            labels: {
                color: '#6c757d',
                usePointStyle: true,
            },
        },
    },
    scales: {
        x: {
            ticks: { color: '#6c757d' },
            grid: { display: false },
        },
        y: {
            ticks: { color: '#6c757d' },
            grid: { color: 'rgba(108,117,125,0.12)' },
        },
    },
};

const createChart = (element) => {
    const type = element.dataset.chartType;
    const labels = JSON.parse(element.dataset.labels || '[]');
    const values = JSON.parse(element.dataset.values || '[]');
    const palette = JSON.parse(
        element.dataset.colors ||
            '["#364dff","#28A745","#FFC107","#DC3545","#6F42C1","#17A2B8"]'
    );

    new Chart(element, {
        type,
        data: {
            labels,
            datasets: [
                {
                    data: values,
                    label: element.dataset.label || '',
                    borderColor: palette[0],
                    backgroundColor:
                        type === 'line'
                            ? 'rgba(54,77,255,0.12)'
                            : palette.map((color) => `${color}CC`),
                    fill: type === 'line',
                    tension: 0.35,
                    borderWidth: 2,
                },
            ],
        },
        options:
            type === 'doughnut' || type === 'pie'
                ? {
                      responsive: true,
                      maintainAspectRatio: false,
                      plugins: chartDefaults.plugins,
                  }
                : chartDefaults,
    });
};

const initCharts = () => {
    document.querySelectorAll('[data-chart-type]').forEach((element) => {
        if (!element.dataset.chartReady) {
            createChart(element);
            element.dataset.chartReady = 'true';
        }
    });
};

const initCalendar = () => {
    const calendarElement = document.getElementById('examCalendar');

    if (!calendarElement || calendarElement.dataset.calendarReady) {
        return;
    }

    const calendar = new Calendar(calendarElement, {
        plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin, listPlugin],
        initialView: window.innerWidth < 768 ? 'listWeek' : 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listWeek',
        },
        height: 560,
        events: JSON.parse(calendarElement.dataset.events || '[]'),
    });

    calendar.render();
    calendarElement.dataset.calendarReady = 'true';
};

const applyTheme = (theme) => {
    document.documentElement.classList.toggle('dark', theme === 'dark');
};

const initThemeToggle = () => {
    const key = 'spmb-theme';
    const stored = localStorage.getItem(key) || 'light';

    applyTheme(stored);

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const nextTheme = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
            localStorage.setItem(key, nextTheme);
            applyTheme(nextTheme);
        });
    });
};

document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle();
    initCharts();
    initCalendar();
});
