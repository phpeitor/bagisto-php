<v-charts-bar {{ $attributes }}></v-charts-bar>

@pushOnce('scripts')
    <!-- SEO Vue Component Template -->
    <script
        type="text/x-template"
        id="v-charts-bar-template"
    >
        <canvas
            :id="$.uid + '_chart'"
            class="flex w-full items-end"
            :style="'aspect-ratio:' + aspectRatio + '/1'"
            style=""
        ></canvas>
    </script>

    <script type="module">
        app.component('v-charts-bar', {
            template: '#v-charts-bar-template',

            props: {
                labels: {
                    type: Array, 
                    default: [],
                },

                datasets: {
                    type: Array, 
                    default: true,
                },

                aspectRatio: {
                    type: Number, 
                    default: 3.23,
                },
            },

            data() {
                return {
                    chart: undefined,
                }
            },

            mounted() {
                this.prepare();
            },

            methods: {
                prepare() {
                    if (this.chart) {
                        this.chart.destroy();
                    }

                    this.chart = new Chart(document.getElementById(this.$.uid + '_chart'), {
                        type: 'bar',
                        
                        data: {
                            labels: this.labels,

                            datasets: this.datasets,
                        },
                
                        options: {
                            aspectRatio: this.aspectRatio,

                            // Metadatape look: hairline grid, flat ticks, ink tooltip (admin-ux.css).
                            datasets: {
                                bar: { borderRadius: 4, borderSkipped: false, maxBarThickness: 14 },
                            },

                            plugins: {
                                legend: {
                                    display: false
                                },

                                tooltip: {
                                    backgroundColor: '#26251E',
                                    titleColor: '#FFF',
                                    bodyColor: '#E6E5E0',
                                    padding: 10,
                                    cornerRadius: 10,
                                    displayColors: false,
                                    titleFont: { family: 'Geist', weight: '500' },
                                    bodyFont: { family: 'Geist Mono' },
                                },
                            },

                            scales: {
                                x: {
                                    beginAtZero: true,
                                    grid: { display: false },
                                    border: { color: document.documentElement.classList.contains('dark') ? '#374151' : '#E6E5E0' },
                                    ticks: {
                                        color: '#807D72',
                                        font: { family: 'Geist Mono', size: 10 },
                                        maxRotation: 0,
                                        autoSkip: true,
                                        maxTicksLimit: 6,
                                    },
                                },

                                y: {
                                    beginAtZero: true,
                                    grace: '10%',
                                    border: { display: false },
                                    grid: { color: document.documentElement.classList.contains('dark') ? 'rgba(255,255,255,.06)' : '#EFEEE8' },
                                    ticks: {
                                        color: '#807D72',
                                        font: { family: 'Geist Mono', size: 10 },
                                        maxTicksLimit: 5,
                                        precision: 0,
                                    },
                                }
                            }
                        }
                    });
                }
            }
        });
    </script>
@endPushOnce