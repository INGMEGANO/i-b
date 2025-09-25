<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>Informe Neumatica - Informes</title>
  <meta charset="utf-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1"><link rel='stylesheet' href='//maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css'><link rel="stylesheet" href="./style.css">

</head>
<body>
<!-- partial:index.partial.html -->
<body>
  <nav class="navbar navbar-default" data-spy="affix" data-offset-top="30">
    <div class="container-fluid">
      <div class="navbar-header">
        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
          <span class="sr-only">Toggle navigation</span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>
        <a class="navbar-brand" href="#"><img src="LOGO-ZONA-SEGURA-IMAGEN.jpg" width="116" height="33"></a>
      </div>

      <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
        <ul class="nav navbar-nav">
          <!--
          <li class="active"><a href="#">Opción 1 <span class="sr-only">(current)</span></a></li>
          <li><a href="#">Opción 2</a></li>
          -->
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Informes<span class="caret"></span></a>
            <ul class="dropdown-menu">
              <li><a href="index.php?pagina=mercancia_transito.php&titulo=MERCANCIA EN TRANSITO">Mercancia en transito</a></li>
              <li><a href="index.php?pagina=reembolso.php&titulo=REEMBOLSO">Reembolso</a></li>
              <li><a href="index.php?pagina=precosteo.php&titulo=PRECOSTEO">Precosteo</a></li>
              <li><a href="index.php?pagina=pedidos_nacionalizados.php&titulo=PEDIDOS NACIONALIZADOS">Pedido Nacionalizados</a></li>
              <!--
              <li role="separator" class="divider"></li>
              <li><a href="#">Una opción separada</a></li>
              <li role="separator" class="divider"></li>
              <li><a href="#">Otra opción separada</a></li>
              -->
            </ul>
          </li>
        </ul>
        <form class="navbar-form navbar-right" role="search">
          <div class="form-group">
            <input type="text" class="form-control" placeholder="Buscar">
          </div>
          <button type="submit" class="btn btn-default">Ir</button>
        </form>
        <ul class="nav navbar-nav navbar-right">
          <!--
          <li><a href="#">Opción derecha</a></li>
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Más Opciones <span class="caret"></span></a>
            <ul class="dropdown-menu">
              <li><a href="#">Acción</a></li>
              <li><a href="#">Otra acción</a></li>
              <li><a href="#">Hacer algo distinto</a></li>
              <li role="separator" class="divider"></li>
              <li><a href="#">Una opción separada</a></li>
            </ul>
          </li>
        -->
        </ul>
      </div>
    </div>
  </nav>
  <h2 class="text-center"><?php if(isset($_GET['titulo'])){  echo $_GET['titulo']; } ?></h2>
  <hr>
  <?php 
  if(isset($_GET['pagina'])){
  include($_GET['pagina']); 
  }
  ?>
</body>
<!-- partial -->
  <script src='//cdnjs.cloudflare.com/ajax/libs/jquery/3.0.0-alpha1/jquery.min.js'></script>
<script src='//maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js'></script>
</body>
</html>
