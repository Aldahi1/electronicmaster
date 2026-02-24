<?php
/*funcion para llamar el archivo conexion.php*/
include ('conexion.php');

/*variables del formulario*/ 
$nombre = $_POST['nombre'];
$apellidoPaterno = $_POST['ap_paterno']; 
$apellidoMaterno = $_POST['ap_materno']; 
$correo = $_POST['email'];
$password = $_POST['password'];
$passwordDos = $_POST['confirm_password'];

/*Compara que las contraseñas sean iguales*/ 
if ($password !=passwordDos ) {
    echo "Verifica la contraseña"; /* Manda mensaje que son diferentes*/ 
}else{
    /*Variable de consulta con las funcion de insert into*/ 
$consulta = mysql_query($conexion, "Insert into cliente
(nombre, ap_paterno, ap_materno, correo_electronico, password1, password2) values ('$nombre', '$apellidoPaterno',
'$apellidoMaterno', '$correo','$password','$passwordDos')
");
if (!$consulta) {/*Si hay error en los datos no se realiza la insercion*/ 
echo "Error al reazlizar un registro";
}else {
    require("login.html");
}
}
mysql_close($conexion);/*cierre de la variable de conexion*/ 
?>
