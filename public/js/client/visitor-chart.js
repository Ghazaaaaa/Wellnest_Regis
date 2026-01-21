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
                        label: "Registered",
                        backgroundColor: "#36AFB2",
                        borderColor: "#01b7ba",
                        borderWidth: 2,
                        borderRadius: 5,
                        data: data.registered,
                    },
                    {
                        label: "Check In",
                        backgroundColor: "#FDDC71",
                        borderColor: "#ffd753",
                        borderWidth: 2,
                        borderRadius: 5,
                        data: data.scanned, 
                    },
                ],
            },
            options: {
                responsive: true,
                animation: false,
                scales: {
                     x: {
                        ticks: {
                            color: '#403d3d'  
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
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
            url: route('client.get-visitor-chart-data'),
            method: "GET",
            data: { token: token }, // dikirim sebagai query string
            dataType: "json",
            success: function (response) {
                renderChart(response);
            },
            error: function (xhr, status, error) {
                console.error("Error loading chart data:", error);
            }
        });
    }

    // Initial load
    loadChartData();

    // Reload every 5 seconds
    setInterval(loadChartData, 5000);
});


function getTokenFromUrl() {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('token');
}
