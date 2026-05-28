# Proyecto Hospitalario

Este proyecto forma parte de las prácticas de Linux en el marco de la capacitación en Desarrollo de Software Hospitalario.
Se utilizaron comandos básicos de Linux relacionados con la administración de directorios, permisos e instalación de paquetes.

## Entorno Utilizado

Linux Ubuntu

## Comandos utilizados

```bash
uname -a
pwd
whoami
```

## Creación de carpetas

```bash
mkdir {frontend,backend,docs}
tree
```

## Creación de archivos

```bash
touch README.md
touch backend/app.py
touch frontend/index.html
touch docs/documents.txt
```

## Edición de archivos

```bash
nano README.md
nano backend/app.py
nano frontend/index.html
```

## Permisos

```bash
chmod 755 frontend
chmod 755 backend
chmod 755 docs
chmod 644 README.md
ls -al
```

## Instalación de paquetes

```bash
sudo apt update
sudo apt install htop
tree --version
htop --version
```