<?php
$buahs = [
[
  "nama"=> "Mangga","ket"=> "Biasa aja"
],
[
  "nama"=> "Jeruk","ket"=> "Biasa aja"
],
[
  "nama"=> "Alpukat","ket"=> "Biasa aja"
],
]
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
<style>
  .isi{
    display: flex;
  }
  .isi .card{
    margin: 8px;
  }
</style>
  <body>
    <h1>Daftar buah-buahan</h1>
    <hr>
    <div class="isi">
          <?php foreach ($buahs as $buah): ?>
            <div class="card" style="width: 18rem;">
                <?php if ($buah["nama"] == "Jeruk"): ?>
                    <div class="card-body" style="background-color: orange; border-radius:5px">
                    <?php else : ?>
                        <div class="card-body">
                        <?php endif; ?>
                        <h5 class="card-title"><?php echo $buah["nama"] ?></h5>
                        <p class="card-text"><?php echo $buah["ket"] ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
      </div>      
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>


</html>