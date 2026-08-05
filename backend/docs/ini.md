# Instalación del entorno de desarrollo

## Requisitos

- Windows 11
- WSL2
- Ubuntu 24.04 LTS
- VS Code
- DBeaver

---

## 1. Actualizar Ubuntu

```bash
sudo apt update
sudo apt upgrade -y
```

---

## 2. Instalar utilidades

```bash
sudo apt install -y \
curl \
wget \
git \
zip \
unzip \
software-properties-common \
apt-transport-https \
ca-certificates \
gnupg \
lsb-release
```

---

## 3. Instalar PHP

```bash
sudo add-apt-repository ppa:ondrej/php -y

sudo apt update
```

```bash
sudo apt install -y \
php8.3 \
php8.3-cli \
php8.3-common \
php8.3-fpm \
php8.3-pgsql \
php8.3-mbstring \
php8.3-xml \
php8.3-curl \
php8.3-intl \
php8.3-zip \
php8.3-bcmath \
php8.3-gd \
php8.3-soap \
php8.3-opcache
```
sudo apt install php8.5-cli  # version 8.5.4-0ubuntu1.1, or
sudo apt install php-cli     # version 2:8.5+99ubuntu1

sudo apt install -y \
php8.5-common \
php8.5-pgsql \
php8.5-mbstring \
php8.5-xml \
php8.5-curl \
php8.5-intl \
php8.5-zip \
php8.5-bcmath \
php8.5-gd \
php8.5-opcache

Verificar:

```bash
php -v
```

---

## 4. Instalar Composer

```bash
cd ~

php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"

php composer-setup.php

sudo mv composer.phar /usr/local/bin/composer

rm composer-setup.php
```

Verificar:

```bash
composer --version
```

---

## 5. Instalar Symfony CLI

```bash
curl -1sLf 'https://dl.cloudsmith.io/public/symfony/stable/setup.deb.sh' | sudo -E bash

sudo apt install symfony-cli
```

Verificar:

```bash
symfony version

symfony check:requirements
```


---

## 6. Instalar PostgreSQL

```bash
sudo apt install -y postgresql postgresql-contrib
```

```bash
sudo service postgresql start
```

Verificar:

```bash
sudo service postgresql status
```

Entrar al servidor:

```bash
sudo -u postgres psql

ALTER USER postgres WITH PASSWORD 'TuPasswordSegura';
```

Salir:

```sql
\q
```

---

## 7. Instalar Node.js mediante NVM

```bash
curl -o- https://raw.githubusercontent.com/nvm-sh/nvm/v0.40.3/install.sh | bash
```

```bash
source ~/.bashrc
```

```bash
nvm install --lts

nvm alias default lts/*
```

Verificar:

```bash
node -v

npm -v
```

---

## 8. Crear el proyecto Symfony

```bash
mkdir -p ~/projects

cd ~/projects

symfony new virtual-store-backend --webapp
```

Entrar al proyecto:

```bash
cd virtual-store-backend
```

Levantar el servidor:

```bash
symfony serve
```

---

## Herramientas utilizadas

- PHP 8.3
- Composer
- Symfony CLI
- PostgreSQL
- Node.js LTS
- npm
- Git
- VS Code
- DBeaver



## CORS 

composer require nelmio/cors-bundle