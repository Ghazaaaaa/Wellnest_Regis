$(document).ready(function () {
    let chartInstance = null;
    const ctx = document.getElementById("visitorChart").getContext("2d");

    function renderChart(data) {
        if (chartInstance) {
            chartInstance.destroy();
        }

        chartInstance = new Chart(ctx, {
            type: "bar",
            data: {
                labels: data.labels, 
                datasets: [
                    {
                        label: "Total Registered (Tiket/QR)",
                        backgroundColor: "#36AFB2", 
                        borderColor: "#01b7ba",
                        borderWidth: 1,
                        data: data.registered, 
                    },
                    {
                        label: "Entered (Sudah Scan)",
                        backgroundColor: "#FDDC71", 
                        borderColor: "#ffd753",
                        borderWidth: 1,
                        data: data.entered, 
                    }
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        ticks: {
                            color: '#403d3d'  
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1 
                        },
                    }
                },
                plugins: {
                    legend: {
                        labels: {
                            color: '#535353' 
                        }
                    }
                }
            }
        });
    }

    function loadChartData() {
        const token = getTokenFromUrl();
        $.ajax({
            url: route('concert.get-concertVisitor-chart-data'),
            method: "GET",
            data: { token: token },
            dataType: "json",
            success: function (response) {
                // Pastikan response memiliki format: { labels: [], registered: [], entered: [] }
                renderChart(response);
            },
            error: function (xhr, status, error) {
                console.error("Error loading chart data:", error);
            }
        });
    }

    loadChartData();
    setInterval(loadChartData, 5000); // Polling setiap 5 detik
});


function getTokenFromUrl() {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('token');
}
