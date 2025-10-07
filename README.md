TPF N°2

Descripción
Implementación de una aplicación web con PHP y MySQL utilizando Docker y Docker Compose.  
La aplicación conecta con una base de datos MySQL y muestra el contenido de la tabla `pacientes` de la base `clinicadb`.

Tecnologías
- PHP 8.2 con Apache  
- MySQL 8.0  
- Docker Desktop y Docker Compose  

Instrucciones de ejecución
1. Descargar o clonar el proyecto desde GitHub
git clone https://github.com/nbsantillan/pfo2-app.git
cd pfo2-app

2. Levantar los contenedores de Docker

El proyecto ya incluye los archivos de configuración necesarios (Dockerfile y docker-compose.yml).
Para ejecutar el entorno, usar el siguiente comando:

docker compose up -d --build

3. Acceder a la aplicación

Abrir el navegador y dirigirse a:
http://localhost:8080

Base de datos
La base de datos se crea automáticamente al levantar los contenedores.
Contiene una tabla `pacientes` con datos de ejemplo utilizados por la aplicación.


Imagen en Docker Hub
La imagen del proyecto fue publicada en Docker Hub para su distribución.

Repositorio:
https://hub.docker.com/r/nbsantillan/pfo2-app

Versión: 1.0.0

Comandos utilizados para etiquetar y subir la imagen:
docker tag pfo2-app nbsantillan/pfo2-app:1.0.0
docker push nbsantillan/pfo2-app:1.0.0
