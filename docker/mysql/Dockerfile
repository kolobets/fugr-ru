FROM mysql:8.0

ENV MYSQL_ROOT_PASSWORD=root_password
ENV MYSQL_DATABASE=task_manager
ENV MYSQL_USER=task_user
ENV MYSQL_PASSWORD=task_password

COPY init.sql /docker-entrypoint-initdb.d/