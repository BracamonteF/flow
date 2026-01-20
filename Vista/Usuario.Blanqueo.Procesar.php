<?php

include_once __DIR__ . '/../Cruda/Core.Init.php';
$Mapper = new \Mappers\Usuario();
$ObjetoCreado = new \Modelo\Usuario($_POST);
$idObjetoEditado = $ObjetoCreado->getId();
$editaElSuyo = ($idObjetoEditado == $_SESSION['id_usuario']);
if(!$editaElSuyo)
    \Cruda\SessionManager::checkPermisoRedirect(\Cruda\PermisosSistema::BLANQUEO_CLAVE);
$idObjetoEditado = $Mapper->updatePassword($ObjetoCreado);
?>
<html>

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <title><?= \Cruda\Constantes::NOMBRE_SISTEMA; ?> - Usuarios</title>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>

    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5><i class="oi oi-pencil"> </i> Blanquear Contraseña</h5>
            </div>
            <div class="card-body">
                <?php if ($idObjetoEditado) { ?>
                    <p class="alert alert-success">Operaci&oacute;n realizada con &eacute;xito.</p>
                    <p>Clave blanqueada correctamente.</p>
                <?php } ?>
                <?php if (!$idObjetoEditado) { ?>
                    <p class="alert alert-danger">Hubo un error</p>
                    <p>No fue posible blanquear la clave. Por favor, intente nuevamente. Si el problema persiste, contacte el administrador del sistema.</p>
                <?php } ?>
            </div>
            <div class="card-footer">
            <p>Opciones:</p>
                <?php if ($editaElSuyo) { ?>
                    <a class="btn btn-outline-primary" href="http://<?php echo \Cruda\Constantes::IP; ?>/<?php echo $_POST['from']; ?>/Vista/Sesion.Salir.php">
                        <i class="oi oi-account-logout"></i> Volver a Iniciar Sesion
                    </a>
                <?php } else {?>           
                <p>
                    <a href="Usuario.Todo.php" class="btn btn-outline-primary">
                        <i class="oi oi-list"> </i> Ir a Panel de Control
                    </a>
                </p>
                <?php }?> 
            </div>
        </div>
        <div class="row">&nbsp;</div>

    </div>
    <?php include_once "../gui/footer.php"; ?>
</body>

</html>