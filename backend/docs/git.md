# Subir un repositorio local a GitHub

## 1. Entrar a la carpeta del proyecto

``` bash
cd ruta/de/tu/proyecto
```

## 2. Verificar el estado

``` bash
git status
```

## 3. Verificar los commits

``` bash
git log --oneline
```

## 4. Agregar el remoto

HTTPS:

``` bash
git remote add origin https://github.com/USUARIO/REPOSITORIO.git
```

SSH:

``` bash
git remote add origin git@github.com:USUARIO/REPOSITORIO.git
```

## 5. Verificar el remoto

``` bash
git remote -v
```

## 6. Subir los cambios

Si la rama es `main`:

``` bash
git push -u origin main
```

Si la rama es `master`:

``` bash
git push -u origin master
```

Después bastará con:

``` bash
git push
```

## Verificar la rama

``` bash
git branch
```

## Si el repositorio remoto tiene README, .gitignore o licencia

``` bash
git pull origin main --allow-unrelated-histories
git push origin main
```



## git config

``` bash
git config --global --list
git config --global user.email
git config --global user.name
```
