<!doctype html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.84.0">
    <title>payme</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.0/examples/album-rtl/">
    <?php
    require_once "functions/pdo_conn.php"; ?>


    <?php
    // $query = "SELECT score.id,users.name, users.family, score.mark
    // FROM score
    // INNER JOIN users
    // ON score.user_id=users.id";
    // $stm = $conn->prepare($query);
    // $stm->execute();
    // $posts = $stm->fetchAll(PDO::FETCH_OBJ);
    ?>

    <?php
    $query = "SELECT SUM(money) as sumpay
FROM payment
WHERE status = 0;";
    $stm = $conn->prepare($query);
    $stm->execute();
    $sumpays = $stm->fetch(PDO::FETCH_OBJ);

    ?>
    <?php
    $query = "SELECT SUM(money) as sumpayp
FROM payment
WHERE status = 1;";
    $stm = $conn->prepare($query);
    $stm->execute();
    $sumpaysp = $stm->fetch(PDO::FETCH_OBJ);
    ?>

    <?php
    $query = "SELECT * FROM category";
    $stm = $conn->prepare($query);
    $stm->execute();
    $categories = $stm->fetchAll(PDO::FETCH_OBJ);
    ?>

    <?php
    $query = "SELECT * FROM payment WHERE status=0";
    $stm = $conn->prepare($query);
    $stm->execute();
    $paymentsngt = $stm->fetchAll(PDO::FETCH_OBJ);
    ?>

    <?php
    $query = "SELECT * FROM payment WHERE status=1";
    $stm = $conn->prepare($query);
    $stm->execute();
    $paymentspos = $stm->fetchAll(PDO::FETCH_OBJ);
    ?>


    <!-- Bootstrap core CSS -->
    <link href="assets/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <style>
        .bd-placeholder-img {
            font-size: 1.125rem;
            text-anchor: middle;
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none;
        }

        @media (min-width: 768px) {
            .bd-placeholder-img-lg {
                font-size: 3.5rem;
            }
        }
    </style>


</head>

<body>
    <div class="alert alert-primary" role="alert">
        خرج و مخارج روزانه
    </div>
    <div class="container">
        <div class="row">
            <!-- insert payment form -->
            <div class="col-6">
                <form action="http://localhost/payme/insertPayment.php" method="POST">
                    <div class="form-group">
                        <label for="exampleInputEmail1">توضیح هزینه : </label>
                        <br>
                        <input name="desc" type="text" class="form-control" id="exampleInputEmail1">
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">مبلغ هزینه : </label>
                        <br>
                        <input name="money" type="text" class="form-control" id="exampleInputEmail1">
                    </div>
                    <br>
                    <div class="form-group">
                        <label for="exampleInputEmail1">دسته بندی هزینه : </label>
                        <br>
                        <select name="cat_id" class="form-select form-select-sm" aria-label=".form-select-sm example">
                            <option selected> دسته بندی </option>
                            <?php
                            foreach ($categories as $category) {
                            ?>
                                <option value="<?= $category->id ?>">
                                    <?= $category->name ?>
                                </option>

                            <?php
                            }
                            ?>
                        </select>
                    </div>
                    <br>


                    <div class="form-group">
                        <label for="exampleInputEmail1"> مبلغ درآمد یا خرج : </label>
                        <br>
                        <select name="status" class="form-select form-select-sm" aria-label=".form-select-sm example">
                            <option selected value="0">هزینه</option>
                            <option value="1">در آمد</option>
                        </select>
                    </div>
                    <br>
                    <input type="submit" name="submit" value="ثبت" class="btn btn-primary">
                </form>
            </div>

            <!-- end payment users -->

            <!-- insert category form -->
            <div class="col-6">
                <form action="http://localhost/payme/insertCategory.php" method="POST">
                    <div class="form-group">
                        <label for="exampleInputEmail1"> نام دسته بندی : </label>
                        <br>
                        <input name="name" type="text" class="form-control" id="exampleInputEmail1">
                    </div>
                    <br>
                    <input type="submit" name="submit" value="ثبت" class="btn btn-primary">
                </form>
            </div>
        </div>
        <!-- end category  -->

        <div class="row">
            <canvas id="myChart" style="width:100%;max-width:600px"></canvas>

        </div>
        <div class="row">
            <div class="col-6">
                <h3>لیست مخارج : </h3>
                <?php
                foreach ($paymentsngt as $paymentngt) {
                ?>

                    <div class="alert alert-danger" role="alert">
                        <?= $paymentngt->desc ?>
                        <?= number_format($paymentngt->money) ?>
                    </div>
                <?php
                }
                ?>
            </div>

            <div class="col-6">
                <h3>درآمد: </h3>
                <?php
                foreach ($paymentspos as $paymentpost) {
                ?>

                    <div class="alert alert-success" role="alert">
                        <?= $paymentpost->desc ?>
                        <?= $paymentpost->money ?>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
    <script src="assets/dist/js/bootstrap.bundle.min.js"></script>


</body>

</html>
<!DOCTYPE html>
<html>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>

<body>

    <canvas id="myChart" style="width:100%;max-width:600px"></canvas>

    <script>
        const xValues = ["مخارج", "درامد"];
        const yValues = [<?= $sumpays->sumpay ?>, <?= $sumpaysp->sumpayp ?>];
        const barColors = [
            "#b91d47",
            "#00aba9"
        ];

        new Chart("myChart", {
            type: "pie",
            data: {
                labels: xValues,
                datasets: [{
                    backgroundColor: barColors,
                    data: yValues
                }]
            },
            options: {
                title: {
                    display: true,
                    text: "آمار درآمد و مخارج"
                }
            }
        });
    </script>

</body>

</html>