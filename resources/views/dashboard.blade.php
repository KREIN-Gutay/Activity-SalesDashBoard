<!DOCTYPE html>
<html>
<head>
    <title>Sales Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body style="padding: 40px; background: #f3f4f6;">

    <div style="width: 700px; margin: auto; background: white; padding: 30px;">
        <h1>Monthly Sales Graph</h1>
        <canvas id="salesChart"></canvas>
    </div>

   <script>
    const labels = @json($labels);
    const data = @json($data);

    new Chart(document.getElementById('salesChart'), {
        type: 'line',

        data: {
            labels: labels,

            datasets: [{
                label: 'Monthly Sales',
                data: data,

                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79,70,229,0.2)',

                fill: true,
                tension: 0.4,
                borderWidth: 3,

                pointBackgroundColor: '#4f46e5',
                pointRadius: 5
            }]
        },

        options: {
            responsive: true,

            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
</body>
</html>