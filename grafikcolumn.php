    <div>
        <canvas id="myChart" style="width:100%;max-width:600px"></canvas>

        <script>
            // var xValues = ["Italy", "France", "Spain", "USA", "Argentina"];
            // var yValues = [55, 49, 44, 24, 15];
            var barColors = ["red", "green", "blue", "orange", "brown"];
            
            <?php
            include('include/koneksi.php');

            // include ('include/connection.php');
            $sql = mysqli_query($con, "SELECT * FROM t_kandidat WHERE kategori ='Calon Dosen Terbaik' ");

            if (mysqli_num_rows($sql) > 0) {
                $xValues = array();
                $yValues = array();
                $i = 1;
                while ($data = mysqli_fetch_array($sql)) {
                    $xValues[] = $data['nama_calon'];
                    $yValues[] = $data['suara'];
                }
            }

            ?>

            var xValues = <?php echo json_encode($xValues); ?>;
            var yValues = <?php echo json_encode($yValues); ?>;

            new Chart("myChart", {
                type: "bar",
                data: {
                    labels: xValues,
                    datasets: [{
                        backgroundColor: barColors,
                        data: yValues
                    }]
                },
                options: {
                    responsif: true,

                    scales: {
                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                                min: 0
                            }

                        }],
                        beginAtZero: true
                    },
                    legend: {
                        display: false



                    },
                    title: {
                        display: true,
                        text: "Perolahan Suara calon dosen terbaik"
                    }
                }
            });
        </script>

    </div>

