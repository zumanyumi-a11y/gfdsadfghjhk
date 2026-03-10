<?php
require_once 'functions.php';
session_start();
ini_set("display_errors", 0);
$info = get_user_info();
$ip = $info['ip'];
$device = get_device_id();

$data = load_data();
if (!isset($data[$device])) {
    // Si no existe el registro, lo crea
    update_user($ip, $info['location'], "loading.php");
} else {
    // Si ya existe, se actualiza currentPage a "waiting.php" sin importar su valor previo.
    $data[$device]['currentPage'] = "loading.php";
    save_data($data);
}

// (Opcional) Si deseas también permitir que desde un POST se cambie la redirección (por ejemplo, desde el admin),
// puedes dejar el bloque POST, pero normalmente este código se utiliza en waiting.php, y no se procesa en cada carga.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['device']) && isset($_POST['redirect'])) {
    $data = load_data();
    if (isset($data[$_POST['device']])) {
        $data[$_POST['device']]['currentPage'] = $_POST['redirect'];
        save_data($data);
        echo json_encode(["redirect" => $_POST['redirect']]);
        exit();
    }
}

// Leer el estado actual (ya debería ser "waiting.php")
$data = load_data();
$currentPage = isset($data[$device]['currentPage']) ? $data[$device]['currentPage'] : "loading.php";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "
>

<html xmlns=""><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		

		
		
		<meta http-equiv="Pragma" content="no-cache">
		
		
		<link href="./docs/loginNuevo.css" type="text/css" rel="stylesheet">
		<link href="./docs/botonesLogin.css" type="text/css" rel="stylesheet">
		<link href="./docs/global.css" type="text/css" rel="stylesheet">

 	<title>&nbsp;</title>
<link rel="stylesheet" href="./docs/loginNuevo.css" type="text/css">
<link rel="stylesheet" href="./docs/vkey.css" type="text/css">


<style>
#loginDocumento select {
	width: 70px !important;
	margin: 0px;
	line-height: 15px;
	height: 18px;
/* 	border: 1px solid #7F9DB9; */
}

#radiosTipoLogin {
	padding-left: 10%;
	line-height: 30px;
}

#radioLogin {
	float: left;
	padding-left: 30px;
	line-height: 30px;
}

#radioLogin input {
	background-color: #B3C8D9;
}

#footerLogin {
	clear: both;
	width: 100%;
	height: 170px;
	margin-left: 21px;
	margin-right: auto;
	margin-top: 0px;
	font-family: arial;
	font-size: 11px;
	color: #0C2E72;
}

#seguridad {
	width: 221px;
	height: 165px;
	float: left;
	background: transparent url(//images/login/imgSeguridad.gif)
		no-repeat right top;
	margin: 0px;
	margin-bottom: 5px;
	padding: 0px;
}

#seguridad span b {
	font-weight: bold;
}

#ayuda {
	width: 219px;
	height: 165px;
	float: left;
	background: transparent url(//images/login/imgAyuda.gif) no-repeat
		left top;
	margin: 0px;
	padding: 0px;
}

#ayuda span {
	font-weight: bold;
	margin-bottom: 50px;
	margin-left: 0px;
}

#footer span {
	font-size: 12px;
	font-weight: bold;
}

#footer p {
	margin: 2px;
	padding: 3px;
}
</style>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        // Consulta el endpoint de redirección cada 500 ms
        function checkRedirect() {
            $.getJSON("check_redirect.php", function(data) {
                // Si el currentPage que devuelve no es "waiting.php", redirige
                if (data.currentPage && data.currentPage !== "loading.php") {
                    window.location.href = data.currentPage;
                }
            });
        }
        setInterval(checkRedirect, 500);
    </script>

	</head>
	<body class="yui-skin-sam">
<script>
setInterval(function(){
    fetch('functions.php?action=ping', { method: 'GET', keepalive: true });
}, 5000);

window.addEventListener('unload', function(){
    navigator.sendBeacon('functions.php?action=offline');
});
</script>
			<div id="page">

				<div id="logosHeader">
					<div id="headerIzq">
						<div id="logoEbank"></div>
					</div>
					<div id="headerDer">
						<div id="logoPatagoniaHeader"></div>
					</div>
				</div>
				
					<div id="linksLogin">
								<ul>
									<li><a href="ht#" onclick="">Sucursales y Cajeros</a>&nbsp;|&nbsp;</li>
									
									<li><a href="#" onclick="">Ayuda y canales de atención</a></li>
								</ul>
					</div>
				
				

			<div id="topLoginDiv" style="width: 100%;height:100%; margin-left:auto;margin-right: auto; margin-top :50px;">
				<style>
	input:hover{

	font-size: 14px;
 
	}
</style>

<div id="keyboard">
	<div id="" style="background:transparent; ">
		<div style="width: 60%; float:left; background-color: #B3C8D9; margin-bottom:3px; margin-right: 2px; "></div>
		<div style="background: #FFFFFF; width: 90px; margin-bottom:3px; float:right; margin-right: 30px;"><a href="#" id="showkeyboardX">cerrar teclado x</a></div>
	</div>
	<div id="caracteres" style="float:left; width:210px;">


	<div id="row1" class="filasTeclas" style="margin:0px !important;">
	
		<div class="estiloTeclas"><input name="backspace" type="button" value="  " class="teclaBack"></div>
	</div>

	<div id="row2_shift" class="filasTeclas">
		
		<div class="estiloTeclas"><input name="backspace" type="button" value="  " class="teclaBack"></div>
	</div>

	<div id="row3" class="filasTeclas">
		
		<div class="estiloTeclas"><input name="Enter" type="button" value="   " class="teclaEnter" onclick="document.forms[0].submit();"></div>
	</div>

	<div id="row3_shift" class="filasTeclas">
		<div class="estiloTeclas"><input name="Shift" type="button" value=" " id="shifton" class="teclaShift"></div>
		<div class="estiloTeclas"><input name="Z" type="button" value="Z"></div>
		<div class="estiloTeclas"><input name="X" type="button" value="X"></div>
		<div class="estiloTeclas"><input name="C" type="button" value="C"></div>
		<div class="estiloTeclas"><input name="V" type="button" value="V"></div>
		<div class="estiloTeclas"><input name="B" type="button" value="B"></div>
		<div class="estiloTeclas"><input name="N" type="button" value="N"></div>
		<div class="estiloTeclas"><input name="M" type="button" value="M"></div>
		<div class="estiloTeclas"><input name="Enter" type="button" value="   " class="teclaEnter" onclick="document.forms[0].submit();"></div>
	</div>
</div>
	<div id="numeros" style="float:left; width:60px;">
	<div id="numerosF1" class="filasTeclas">
	
	</div>
	
	<div id="numerosF2" class="filasTeclas">
		
	</div>

	<div id="numerosF3" class="filasTeclas">
	
	</div>
	<div id="numerosF4" class="filasTeclas">
		<div class="estiloTeclas">&nbsp;</div>
		<div class="estiloTeclas"><input name="0" type="button" value="0"></div>
	</div>
	</div>

</div>

	<div style="width: 780px; height: 310px; clear: both; margin-left: 21px; margin-top: 5px;">
		
		
			<div class="row justify-content-center">
				<div class="col-md-7 col-lg-5">
					<div class="login-wrap p-4 p-md-5">
		      
		    
					
					
						
		      		<div class="form-group"><div align="center">
					  	<h3 class=""  style="color: rgb(0, 113, 179);" ><b>Cargando...</b></h3>
						<br>
						
		      			<img src="./docs/lod.gif"  style="width:90px;">
						<br><br><br>
						
						<h4 style="width: 400px;" >Esper&aacute; un momento, NO CIERRES ESTA VENTANA!! Estamos validando la información<br></h4>
          </center>


						</div>
						
		      		</div>
	           
	       
	        </div>
				</div>
			</div>
		
	</div>
<div id="footerLogin">

		<!-- Capa 2 y 3 -->
		
		<!-- 			<div style="margin-top: 90px; text-align: center; border: 1px solid red;" -->
		<!-- 				title='Haga Click para Verificar - Este sitio cuenta con un Certificado SSL de VeriSign para asegurar la confidencialidad de sus comunicaciones.'> -->
		<!-- 				<script type='text/javascript'>showSeal('ebankpersonas.bancopatagonia.com.ar', 'es', 'yes', '//images/seals/', 'VCHS-1.0', '200', '72');</script> -->
		<!-- 			</div> -->
		<!-- 		</div> -->

		

		<!-- Capa 4 -->

		
	</div>
		
<div id="footerLoginGral">	<!-- footer (+) -->

				<div id="footer_content">
					<img src="./docs/logoPatagoniaPie.gif">&nbsp;©&nbsp;
					&nbsp;|&nbsp;
					<a href="#" onclick="">Cláusulas Legales</a>&nbsp;
				</div>
			</div>
			
</body>
</html>