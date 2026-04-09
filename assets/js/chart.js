// CivicConnect - Charts JavaScript

/**
 * Create status distribution chart
 */
function createStatusChart(canvasId, pending, inProgress, resolved, rejected) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;
    
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'In Progress', 'Resolved', 'Rejected'],
            datasets: [{
                data: [pending, inProgress, resolved, rejected],
                backgroundColor: [
                    '#e74c3c',  // Pending - Red
                    '#f39c12',  // In Progress - Orange
                    '#27ae60',  // Resolved - Green
                    '#95a5a6'   // Rejected - Gray
                ],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        font: {
                            size: 12,
                            weight: 'normal'
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((context.parsed / total) * 100).toFixed(1);
                            return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });
}

/**
 * Create category breakdown chart
 */
function createCategoryChart(canvasId, categories, data) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: categories,
            datasets: [{
                label: 'Number of Issues',
                data: data,
                backgroundColor: '#3498db',
                borderColor: '#2980b9',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            indexAxis: 'y',
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Issues'
                    }
                }
            }
        }
    });
}

/**
 * Create time series chart (Issues over time)
 */
function createTimeSeriesChart(canvasId, labels, data) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Issues Reported',
                data: data,
                backgroundColor: 'rgba(52, 152, 219, 0.1)',
                borderColor: '#3498db',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 5,
                pointBackgroundColor: '#3498db',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top'
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 10,
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 12
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Issues'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Date'
                    }
                }
            }
        }
    });
}

/**
 * Create resolution rate gauge chart
 */
function createResolutionGaugeChart(canvasId, resolutionRate) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;
    
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Resolved', 'Pending'],
            datasets: [{
                data: [resolutionRate, 100 - resolutionRate],
                backgroundColor: ['#27ae60', '#e74c3c'],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.parsed + '%';
                        }
                    }
                }
            }
        }
    });
}

/**
 * Create comparison chart (Multiple datasets)
 */
function createComparisonChart(canvasId, categories, datasets) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;
    
    const colors = ['#3498db', '#27ae60', '#e74c3c', '#f39c12', '#9b59b6'];
    
    const chartDatasets = datasets.map((dataset, index) => ({
        label: dataset.label,
        data: dataset.data,
        backgroundColor: colors[index % colors.length],
        borderColor: colors[index % colors.length],
        borderWidth: 1
    }));
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: categories,
            datasets: chartDatasets
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

/**
 * Create priority score chart
 */
function createPriorityChart(canvasId, complaints) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;
    
    // Sort by priority and get top 10
    const topComplaints = complaints.sort((a, b) => b.priority_score - a.priority_score).slice(0, 10);
    
    new Chart(ctx, {
        type: 'horizontalBar',
        data: {
            labels: topComplaints.map(c => c.title.substring(0, 20)),
            datasets: [{
                label: 'Priority Score',
                data: topComplaints.map(c => c.priority_score),
                backgroundColor: '#f39c12',
                borderColor: '#d68910',
                borderWidth: 1
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                x: {
                    beginAtZero: true
                }
            }
        }
    });
}

/**
 * Create votes leaderboard chart
 */
function createVotesChart(canvasId, complaints) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;
    
    // Sort by votes and get top 10
    const topComplaints = complaints.sort((a, b) => b.vote_count - a.vote_count).slice(0, 10);
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: topComplaints.map(c => c.title.substring(0, 15)),
            datasets: [{
                label: 'Upvotes',
                data: topComplaints.map(c => c.vote_count),
                backgroundColor: '#3498db',
                borderColor: '#2980b9',
                borderWidth: 1
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                x: {
                    beginAtZero: true
                }
            }
        }
    });
}

/**
 * Create stacked bar chart (Status by category)
 */
function createStackedChart(canvasId, categories, pending, inProgress, resolved) {
    const ctx = document.getElementById(canvasId);
    if (!ctx) return;
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: categories,
            datasets: [
                {
                    label: 'Pending',
                    data: pending,
                    backgroundColor: '#e74c3c'
                },
                {
                    label: 'In Progress',
                    data: inProgress,
                    backgroundColor: '#f39c12'
                },
                {
                    label: 'Resolved',
                    data: resolved,
                    backgroundColor: '#27ae60'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                x: {
                    stacked: true
                },
                y: {
                    stacked: true,
                    beginAtZero: true
                }
            }
        }
    });
}

/**
 * Destroy chart
 */
function destroyChart(canvasId) {
    const canvas = document.getElementById(canvasId);
    if (canvas && canvas.chart) {
        canvas.chart.destroy();
    }
}

/**
 * Update chart data
 */
function updateChartData(chart, newData) {
    chart.data.datasets[0].data = newData;
    chart.update();
}

/**
 * Export window object
 */
window.CivicConnectCharts = {
    createStatusChart,
    createCategoryChart,
    createTimeSeriesChart,
    createResolutionGaugeChart,
    createComparisonChart,
    createPriorityChart,
    createVotesChart,
    createStackedChart,
    destroyChart,
    updateChartData
};
