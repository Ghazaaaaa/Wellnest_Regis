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
                labels: data.labels, // Akan muncul "CNN Indonesia Sustainability...", "CNN Day 2"
                datasets: [
                    {
                        label: "Registered",
                        backgroundColor: "rgba(54, 162, 235, 0.5)",
                        data: data.registered, // Mengambil angka [12, 7]
                    },
                    {
                        label: "Qualified (Misi Selesai)",
                        backgroundColor: "rgba(255, 206, 86, 0.5)",
                        data: data.qualified, // Mengambil angka [0, 0] -> Ini yang bikin kosong
                    },
                    {
                        label: "Entered Concert",
                        backgroundColor: "rgba(75, 192, 192, 0.5)",
                        data: data.entered, // Mengambil angka [2, 0]
                    },
                ],
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        suggestedMax: 15 // Supaya kalau datanya kecil, chart tidak terlalu "zoom in"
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
