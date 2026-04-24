#Copiamos codigo actualizado de GitHub
git pull origin main

#Dateamos contenedores
docker compose down

#Inicializamos contenedores y reconstruimos imagenes
docker-compose -f docker-compose.produccion.yml up -d --build