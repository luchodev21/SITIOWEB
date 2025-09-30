<?php 
session_start();
if($_POST){
    if(($_POST['usuario']=="luciano")&&($_POST['contrasenia']=="sistema")){

    $_SESSION['usuario']="ok";
    $_SESSION['nombreUsuario']="Luciano";
    header('Location:inicio.php');

}else{
    $mensaje="Error: El usuario o contraseña son incorrectos";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
</head>
<body>
    <div class="container">
        <div class="row">
        
        <div class="col-md-4">

        </div>

        <div class="col-md-4">
<br/><br/><br/>

<div class="card">
    <div class="card-header">
        login
    </div>
    <div class="card-body">


<?php if (isset($mensaje)) {?>    
    <div class="alert alert-danger" role="alert">
        <?php echo $mensaje; ?>
    
 </div>
<?php } ?>    

    <form method="POST">
        <form>
        <div class = "form-group">
        <label>Usuario</label>
        <input type="text" class="form-control" name="usuario" aria-describedby="" placeholder="">
        </div>

        <div class="form-group">
        <label>Contraseña</label>
        <input type="password" class="form-control" name="contrasenia" placeholder="">
        </div>
        <button type="submit" class="btn btn-primary">Entrar al administrador</button>
    </form>
        
</div>
</div>
</body>
</html>