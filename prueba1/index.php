<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Médico Interactivo</title>
    <link rel="stylesheet" href="estilos.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <header class="header">
        <h1>Dashboard Médico Interactivo</h1>
    </header>

    <main class="container">
        <div class="card upload-card">
            <h2>Cargar Datos Médicos</h2>
            <p>Seleccione un archivo Excel (.xlsx) para analizar y visualizar los datos.</p>
            <form id="uploadForm" enctype="multipart/form-data">
                <input type="file" name="excelFile" id="excelFile" accept=".xlsx" required>
                <button type="submit">Analizar Archivo</button>
            </form>
            <div id="uploadStatus"></div>
        </div>

        <div class="card results-card">
            <h2>Resultados del Análisis</h2>
            <p id="timestamp">Última actualización: Cargando...</p>
            <div class="charts-grid">
                <div class="chart-container">
                    <h3>Pacientes por Diagnóstico</h3>
                    <canvas id="diagnosisChart"></canvas>
                </div>
                <div class="chart-container">
                    <h3>Distribución por Género</h3>
                    <canvas id="genderChart"></canvas>
                </div>
            </div>
            <div id="avgCost" class="avg-cost-container">
                <h3>Costo Promedio de Tratamiento</h3>
                <p id="avgCostValue">Cargando...</p>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadChartData();
        });

        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            e.preventDefault();

            let formData = new FormData(this);
            let statusDiv = document.getElementById('uploadStatus');

            statusDiv.innerHTML = 'Subiendo y analizando...';

            fetch('upload_excel.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                statusDiv.innerHTML = data.message;
                if (data.success) {
                    loadChartData();
                }
            })
            .catch(error => {
                statusDiv.innerHTML = 'Error: ' + error;
            });
        });

        function loadChartData() {
            const url = `resultados.json?v=${new Date().getTime()}`;

            fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error('No se encontraron datos para mostrar. Por favor, suba un archivo.');
                }
                return response.json();
            })
            .then(data => {
                renderCharts(data);
                const timestampEl = document.getElementById('timestamp');
                timestampEl.innerText = `Última actualización: ${new Date(data.last_analysis_timestamp).toLocaleString()}`;
            })
            .catch(error => {
                console.error('Error al cargar los datos:', error);
                document.getElementById('avgCostValue').innerText = 'Error al cargar los datos. Suba un archivo para comenzar.';
            });
        }

        function renderCharts(data) {
            // Clear existing charts if they exist
            if (window.diagnosisChart instanceof Chart) {
                window.diagnosisChart.destroy();
            }
            if (window.genderChart instanceof Chart) {
                window.genderChart.destroy();
            }

            // 1. Gráfico de Diagnósticos (Gráfico de Barras)
            const diagnosisCtx = document.getElementById('diagnosisChart').getContext('2d');
            window.diagnosisChart = new Chart(diagnosisCtx, {
                type: 'bar',
                data: {
                    labels: Object.keys(data.patients_by_diagnosis),
                    datasets: [{
                        label: 'Número de Pacientes',
                        data: Object.values(data.patients_by_diagnosis),
                        backgroundColor: 'rgba(54, 162, 235, 0.6)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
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

            // 2. Gráfico de Género (Gráfico Circular)
            const genderCtx = document.getElementById('genderChart').getContext('2d');
            window.genderChart = new Chart(genderCtx, {
                type: 'pie',
                data: {
                    labels: Object.keys(data.gender_distribution),
                    datasets: [{
                        data: Object.values(data.gender_distribution),
                        backgroundColor: ['rgba(255, 99, 132, 0.6)', 'rgba(54, 162, 235, 0.6)', 'rgba(255, 206, 86, 0.6)'],
                        borderColor: ['rgba(255, 99, 132, 1)', 'rgba(54, 162, 235, 1)', 'rgba(255, 206, 86, 1)'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true
                }
            });

            // 3. Costo Promedio
            const avgCostEl = document.getElementById('avgCostValue');
            avgCostEl.innerText = `$${parseFloat(data.average_treatment_cost).toFixed(2)}`;
        }
    </script>
</body>
</html>
