<div>
    <div class="flex ml-4 mt-4">
        <img src="{{ asset('img/admin.png') }}" alt="Imagen Administrador" class="w-8 h-8 mr-2">
        <h2 class="text-2xl font-semibold text-gray-800">INICIO</h2>
    </div>

    <div class="container mx-auto py-12">
        <div class="flex flex-wrap justify-center gap-6">
            <x-info-card count="{{ $pacientes }}" title="PACIENTES REGISTRADOS" color="green" backgroundColor="green"
                image="img/registro3.png" />
            <x-info-card count="{{ $partos }}" title="SERVICIO DE PARTO" color="blue" backgroundColor="blue"
                image="img/registro.png" />
            <x-info-card count="{{ $consultas }}" title="SERVICIO DE MEDICINA" color="teal" backgroundColor="teal"
                image="img/registro2.png" />
        </div>
    </div>
    {{-- graficas para  medicina tradicional --}}
    <div class="container mx-auto py-12">
        <div style="position: relative; width: 100%; height: 400px;">
            <canvas id="myChart" style="width: 100%; height: 100%;"></canvas>
        </div>
    </div>

    <!-- Nueva gráfica de pastel -->
    <div class="flex items-center justify-center h-screen">
        <div style="position: relative; width: 100%; max-width: 600px; height: 400px;">
            <canvas id="pieChart" style="width: 100%; height: 100%;"></canvas>
        </div>
    </div>
    <!-- Nueva gráfica de enfermedades -->
    <div class="container mx-auto py-12">
        <div style="position: relative; width: 100%; height: 400px;">
            <canvas id="enfermedadesChart" style="width: 100%; height: 100%;"></canvas>
        </div>
    </div>

    {{-- graficas para control de parto --}}

    <div class="container mx-auto py-12">
        <div style="position: relative; width: 100%; height: 400px;">
            <canvas id="prenatalChart" style="width: 100%; height: 100%;"></canvas>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Gráfica de barras
            const ctx = document.getElementById('myChart').getContext('2d');
            const myChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Masculino',
                        data: [],
                        backgroundColor: '#36A2EB',
                        borderWidth: 1
                    }, {
                        label: 'Femenino',
                        data: [],
                        backgroundColor: '#FF6384',
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y', // Cambiar el eje principal a y
                    responsive: true,
                    scales: {
                        x: {
                            beginAtZero: true
                        }
                    },
                    plugins: {
                        legend: {
                            position: 'top'
                        },
                        title: {
                            display: true,
                            text: 'ATENCIÓN EN MEDICINA TRADICIONAL'
                        }
                    }
                }
            });

            const url = '{{ route('api.usuarios.index') }}';

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    const ageGroups = [0, 0, 0, 0, 0]; // 0-20, 21-40, 41-60, 61-80, 81+
                    const maleCounts = [0, 0, 0, 0, 0];
                    const femaleCounts = [0, 0, 0, 0, 0];
                    const currentYear = new Date().getFullYear();

                    data.forEach(user => {
                        const birthYear = new Date(user.nacimiento).getFullYear();
                        const age = currentYear - birthYear;

                        let index;
                        if (age <= 20) index = 0;
                        else if (age <= 40) index = 1;
                        else if (age <= 60) index = 2;
                        else if (age <= 80) index = 3;
                        else index = 4;

                        if (user.genero) {
                            maleCounts[index]++;
                        } else {
                            femaleCounts[index]++;
                        }
                    });

                    myChart.data.labels = ['0-20 años', '21-40 años', '41-60 años', '61-80 años', '81+ años'];
                    myChart.data.datasets[0].data = maleCounts;
                    myChart.data.datasets[1].data = femaleCounts;
                    myChart.update();
                })
                .catch(error => console.log(error));

            // Gráfica de pastel
            const pieCtx = document.getElementById('pieChart').getContext('2d');
            const pieChart = new Chart(pieCtx, {
                type: 'pie',
                data: {
                    labels: ['Masculino', 'Femenino'],
                    datasets: [{
                        label: 'Distribución de Género',
                        data: [],
                        backgroundColor: ['#36A2EB', '#FF6384'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        title: {
                            display: true,
                            text: 'ATENCIÓN DE PACIENTES POR GÉNERO EN MEDICINA TRADICIONAL'
                        }
                    },
                    tooltips: {
                        callbacks: {
                            label: function(context) {
                                var label = context.label || '';
                                var value = context.raw || '';
                                var percentage = context.parsed * 100 + '%';
                                return label + ': ' + value + ' (' + percentage + ')';
                            }
                        }
                    }
                }
            });

            fetch(url)
                .then(response => response.json())
                .then(data => {
                    let maleCount = 0;
                    let femaleCount = 0;

                    data.forEach(user => {
                        if (user.genero) {
                            maleCount++;
                        } else {
                            femaleCount++;
                        }
                    });

                    pieChart.data.datasets[0].data = [maleCount, femaleCount];
                    pieChart.update();
                })
                .catch(error => console.log(error));

        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const enfermedadesCtx = document.getElementById('enfermedadesChart').getContext('2d');

            const enfermedadesChart = new Chart(enfermedadesCtx, {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Número de Consultas',
                        data: [],
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 2
                    }]
                },
                options: {
                    indexAxis: 'y', // Cambia el eje principal a horizontal
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'right', // Posiciona la leyenda a la derecha
                        },
                        title: {
                            display: true,
                            text: 'NÚMERO DE CONSULTAS POR ENFERMEDAD MEDICINA TRADICIONAL'
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true
                        }
                    }
                }
            });

            fetch('{{ route('api.report.enfermedades') }}')
                .then(response => response.json())
                .then(data => {
                    if (data.length === 0) {
                        console.log("No data found");
                        return;
                    }

                    const labels = data.map(enfermedad => enfermedad.nombre);
                    const counts = data.map(enfermedad => enfermedad.count);

                    enfermedadesChart.data.labels = labels;
                    enfermedadesChart.data.datasets[0].data = counts;
                    enfermedadesChart.update();
                })
                .catch(error => {
                    console.log("Error fetching data:", error);
                });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const prenatalCtx = document.getElementById('prenatalChart').getContext('2d');

            const prenatalChart = new Chart(prenatalCtx, {
                type: 'bar',
                data: {
                    labels: [
                        'Control Prenatal',
                        'Parto Establecimiento',
                        'Parto Domicilio',
                        'Control Nacido',
                        'Control Madre',
                        'Deceso Nacido',
                        'Deceso Madre',
                        'Referencia Continuada',
                        'Prevención'
                    ],
                    datasets: [{
                        data: [],
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.2)',
                            'rgba(54, 162, 235, 0.2)',
                            'rgba(255, 206, 86, 0.2)',
                            'rgba(75, 192, 192, 0.2)',
                            'rgba(153, 102, 255, 0.2)',
                            'rgba(255, 159, 64, 0.2)',
                            'rgba(201, 203, 207, 0.2)',
                            'rgba(255, 99, 132, 0.2)',
                            'rgba(54, 162, 235, 0.2)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(153, 102, 255, 1)',
                            'rgba(255, 159, 64, 1)',
                            'rgba(201, 203, 207, 1)',
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        title: {
                            display: true,
                            text: 'SERVICIO DE PARTO CON MEDICINA TRADICIONAL'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = prenatalChart.data.labels[context.dataIndex] + ': ';
                                    label += context.parsed.y;
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            fetch('{{ route('api.report.prenatal') }}')
                .then(response => response.json())
                .then(data => {
                    prenatalChart.data.datasets[0].data = [
                        data.control_prenatal_count,
                        data.parto_establecimiento_count,
                        data.parto_domicilio_count,
                        data.control_nacido_count,
                        data.control_madre_count,
                        data.deceso_nacido_count,
                        data.deceso_madre_count,
                        data.ref_cont_count,
                        data.prevencion_count
                    ];

                    prenatalChart.update();
                })
                .catch(error => console.log("Error fetching data:", error));
        });
    </script>



</div>
