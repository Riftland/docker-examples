## Useful commands
| Comando      | Descripción                                                       | Ejemplo                            |
| ------------ | ----------------------------------------------------------------- | ---------------------------------- |
| `FROM`       | Imagen base sobre la que se construye la nueva imagen             | `FROM node:20-alpine`              |
| `WORKDIR`    | Directorio de trabajo (desde el cual funcionarán CMD y ENTRYPOINT)| `WORKDIR /app`                     |
| `COPY`       | Copia archivos desde tu máquina al contenedor                     | `COPY . .`                         |
| `RUN`        | Ejecuta comandos dentro de la imagen durante la build             | `RUN npm install`                  |
| `CMD`        | Comando lanzado al iniciar el contenedor (se puede reemplazar)    | `CMD ["npm", "start"]`             |
| `EXPOSE`     | Declara el puerto que usará el contenedor                         | `EXPOSE 3000`                      |
| `ENV`        | Define variables de entorno dentro de la imagen                   | `ENV NODE_ENV=production`          |
| `ENTRYPOINT` | Fija el comando principal del contenedor (no se puede reemplazar) | `ENTRYPOINT ["node", "server.js"]` |


## Network
```bash
docker network create net_name
```

```bash
docker run -d --name my_docker_app --network net_name image:tag
```