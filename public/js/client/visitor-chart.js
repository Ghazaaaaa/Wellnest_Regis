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
                        backgroundColor: "rgba(54, 162, 235, 0.5)",
                        borderColor: "rgba(54, 162, 235, 1)",
                        borderWidth: 2,
                        borderRadius: 5,
                        data: data.registered,
                    },
                    {
                        label: "Check In",
                        backgroundColor: "rgba(75, 192, 192, 0.5)",
                        borderColor: "rgba(75, 192, 192, 1)",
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
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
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
