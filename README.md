<h1>
  <span style="display:inline-block;width:12px;height:12px;background-color:red;animation: colorChange 3s infinite;"></span>
  Aplicaciones en C y PHP: Conversor de Monedas y Hola Mundo
</h1>

<style>
@keyframes colorChange {
  0% { background-color: red; }
  33% { background-color: blue; }
  66% { background-color: green; }
  100% { background-color: red; }
}
</style>

---

## Nombre del proyecto
Aplicaciones básicas en lenguaje compilado (C) e interpretado (PHP)

---

## Descripción
Este proyecto presenta el desarrollo de dos aplicaciones sencillas con el objetivo de comprender la diferencia entre lenguajes compilados e interpretados.

El primer programa consiste en un conversor de monedas desarrollado en lenguaje C, capaz de realizar conversiones entre quetzales, dólares estadounidenses y euros. Este lenguaje requiere un proceso de compilación previo a su ejecución.

El segundo programa ha sido desarrollado en PHP y muestra un mensaje personalizado en pantalla junto con una imagen generada mediante inteligencia artificial. PHP, al ser un lenguaje interpretado, permite la ejecución directa sin necesidad de compilación.

Ambas aplicaciones fueron ejecutadas en un entorno de máquina virtual utilizando VirtualBox.

---

## Prerrequisitos
Para la correcta ejecución del proyecto, se requiere contar con las siguientes herramientas:

- Sistema operativo Linux (Ubuntu recomendado)
- Compilador de C (GCC)
- Intérprete de PHP
- Servidor web Apache (opcional, para ejecución en navegador)

Instalación de dependencias:

```bash
sudo apt update
sudo apt install build-essential
sudo apt install php
sudo apt install apache2
