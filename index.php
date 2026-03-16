<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mi Página</title>

<style>

/* Fondo que cambia de colores */
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    flex-direction:column;
    font-family: Arial, Helvetica, sans-serif;
    animation:cambiarFondo 10s infinite;
}

/* Animación del fondo */
@keyframes cambiarFondo{
    0%{background:#ff4e50;}
    25%{background:#1e90ff;}
    50%{background:#2ecc71;}
    75%{background:#f39c12;}
    100%{background:#ff4e50;}
}

/* Caja central */
.contenedor{
    background:white;
    padding:30px;
    border-radius:15px;
    text-align:center;
    box-shadow:0px 10px 25px rgba(0,0,0,0.3);
}

/* Texto */
h1{
    color:#333;
    animation:flotar 3s infinite;
}

/* Animación del texto */
@keyframes flotar{
    0%{transform:translateY(0);}
    50%{transform:translateY(-10px);}
    100%{transform:translateY(0);}
}

/* Imagen */
img{
    width:250px;
    border-radius:15px;
    margin-top:15px;
}

/* Conversor */
input, select, button{
    padding:8px;
    margin:5px;
    font-size:14px;
}

button{
    background:#2ecc71;
    border:none;
    color:white;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#27ae60;
}

</style>
</head>

<body>

<div class="contenedor">

<h1>Hola Mundo, Soy Jose Andre ⚽</h1>

<img src="messi.jpeg" alt="Messi">

<br><br>

<h2>💱 Conversor de Monedas</h2>

<input type="number" id="cantidad" placeholder="Cantidad">

<br>

<select id="moneda1">
<option value="GTQ">Quetzales</option>
<option value="USD">Dólares</option>
<option value="EUR">Euros</option>
</select>

a

<select id="moneda2">
<option value="USD">Dólares</option>
<option value="GTQ">Quetzales</option>
<option value="EUR">Euros</option>
</select>

<br>

<button onclick="convertir()">Convertir</button>

<h3 id="resultado"></h3>

</div>

<script>

function convertir(){

let cantidad = document.getElementById("cantidad").value;
let m1 = document.getElementById("moneda1").value;
let m2 = document.getElementById("moneda2").value;

let resultado = 0;

/* tasas aproximadas */
let GTQ_USD = 0.13;
let USD_GTQ = 7.7;
let EUR_USD = 1.08;
let USD_EUR = 0.92;

if(m1=="GTQ" && m2=="USD"){
resultado = cantidad * GTQ_USD;
}
else if(m1=="USD" && m2=="GTQ"){
resultado = cantidad * USD_GTQ;
}
else if(m1=="USD" && m2=="EUR"){
resultado = cantidad * USD_EUR;
}
else if(m1=="EUR" && m2=="USD"){
resultado = cantidad * EUR_USD;
}
else if(m1==m2){
resultado = cantidad;
}

document.getElementById("resultado").innerHTML =
"Resultado: " + resultado.toFixed(2);

}

</script>

</body>
</html>