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
                labels: data.labels, // Nama Event/Gate
                datasets: [
                    {
                        label: "Total Registered (Tiket/QR)",
                        backgroundColor: "rgba(54, 162, 235, 0.6)", // Biru
                        borderColor: "rgb(54, 162, 235)",
                        borderWidth: 1,
                        data: data.registered, // Total Populasi Visitor
                    },
                    {
                        label: "Entered (Sudah Scan)",
                        backgroundColor: "rgba(75, 192, 192, 0.6)", // Hijau Info
                        borderColor: "rgb(75, 192, 192)",
                        borderWidth: 1,
                        data: data.entered, // Yang sudah checkin_at tidak null
                    }
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1 // Agar tidak muncul angka desimal jika visitor sedikit
                        }
                    }
                },
                plugins: {
                    legend: {
                        labels: {
                            color: '#ae8c53' // Warna Gold agar sesuai tema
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
