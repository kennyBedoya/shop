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


## ----- ------ ----------  Error submodulos ------- -------- -------

# Convertir un submódulo Git en una carpeta normal

Si por error ejecutaste `git init` dentro de una subcarpeta (por ejemplo `backend`), Git puede registrarla como un submódulo. Esto se identifica cuando el comando:

```bash
git ls-files --stage
```

muestra una línea similar a:

```text
160000 <hash> backend
```

El valor `160000` indica que `backend` está registrado como un submódulo.

## Paso 1. Eliminar el registro del submódulo

> **Este comando NO elimina la carpeta `backend` de tu disco.** Solo deja de rastrearla como submódulo.

```bash
git rm --cached backend
```

## Paso 2. Agregar nuevamente la carpeta

```bash
git add backend
```

## Paso 3. Verificar el estado

```bash
git status
```

Ahora deberían aparecer todos los archivos del directorio `backend` como archivos normales listos para ser incluidos en el commit.

## Paso 4. Crear el commit

```bash
git commit -m "Convert backend from submodule to regular directory"
```

## Paso 5. Subir los cambios

```bash
git push
```

---

## Verificación

Puedes confirmar que ya no es un submódulo ejecutando:

```bash
git ls-files --stage
```

Ya **no** debe aparecer una línea que comience con:

```text
160000
```

En su lugar, deberán aparecer los archivos individuales de `backend`, por ejemplo:

```text
100644 backend/package.json
100644 backend/index.js
100644 backend/services/usuarios.js
...
```

---

## Si existe un archivo `.gitmodules`

Verifica si existe:

```bash
ls -la
```

o en Windows:

```powershell
dir -Force
```

Si existe un archivo llamado `.gitmodules`, elimínalo y crea un nuevo commit:

```bash
git rm .gitmodules
git commit -m "Remove obsolete git submodule configuration"
git push
```