# Dany's Games

Dany's Games es una tienda online de videojuegos desarrollada como proyecto escolar en la universidad autonoma de sinaloa (UAS). El sistema permite registrar usuarios, iniciar sesión y administrar videojuegos mediante operaciones CRUD.

## Información del producto

**Nombre del producto:** Dany's Games  
**Tipo de sistema:** Tienda online de videojuegos  
**Clase CRUD seleccionada:** Videojuego  

## Integrantes del equipo

- Ahumada Paredes Luis Daniel

## Tecnologías utilizadas

- HTML
- CSS
- PHP
- MySQL
- XAMPP
- phpMyAdmin
- GitHub
- Figma

## Funcionalidades principales

- Interfaz principal de tienda online.
- Registro de usuarios.
- Inicio de sesión.
- Cierre de sesión.
- CRUD de videojuegos.
- Protección de sesión para acceder al panel administrativo.
- Conexión con base de datos MySQL.

## Requisitos del sistema

Para ejecutar este proyecto se necesita:

- XAMPP instalado.
- Apache activo.
- MySQL activo.
- Navegador web.
- Visual Studio Code o cualquier editor de código.

## Instalación

1. Descargar o clonar el repositorio.

git clone URL_DEL_REPOSITORIO

2. Copiar la carpeta del proyecto en:
c:/xampp/htdocs

3. Iniciar XAMPP y activar los servicios "Apache" y "MySQL".

4. Abrir phpMyAdmin:
http://localhost/phpmyadmin/

5. Importar el archivo de base de datos ubicado en:
database/danysGames_db.sql

6. Abrir el proyecto en el navegador:
http://localhost/DanysGames/


## Uso del Sistema 
1. Entrar a la pagina principal.
2. crear una cuenta en el area de registro
3. Iniciar sesion 
4. Entrar en el modulo de videojuegos
5. Agregar nuevos videojuegos  
6. Consultar la lista de videojuegos
7. Editar videojuegos
8. Eliminar videjogos
9. Cerrar sesion al finalizar


## Datos de la base de datos

La base de datos tiene por nombre: danys_games_db
y contiene las siguientes tablas de usuarios:
- id_usuario-Int que se usa para identificar a los usuarios
- nombre-varchar(100) que se utiliza para el nombre de los usuarios
- correo-varchar(100) se usa para registar a los usuarios
- Contraseña-varchar(255)

las tablas de videojuegos son asi:
- id_videojuego-Int que se usa para identificar los juegos
- nombre-vbarchar(100) que se usa para nombrar los juegos
- plataforma-varchar(50) se usa para diferenciar las plataformas(consolas, pc, etc)
- genero-varchar(50) El genero del videojuego
- Precio-decimal(10,2)
- stock-Int es la cantidad disponible de copias
- descripcion-text
- imagen-varchar()255


## Archivos principales
- index.php
- conexion.php
- login.php
- logout.php
- registro.php
- verificar_sesion.php
- videojuegos.php
- crear_videojuegos.php
- editar_videojuegos.php
- eliminar_videojuegos.php
- danys_games_db.sql



# Autor
## Ahumada Paredes Luis Daniel
