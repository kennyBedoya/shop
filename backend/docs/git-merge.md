# Hacer merge de master hacia main y subir los cambios

## 1. Descargar la información más reciente del remoto

```bash
git fetch origin
```

## 2. Cambiar a la rama main

```bash
git checkout main
```

Si la rama `main` no existe localmente:

```bash
git checkout -b main origin/main
```

## 3. Actualizar la rama main con el remoto

```bash
git pull origin main
```

## 4. Hacer merge de la rama master sobre main

```bash
git merge master
```

Si aparecen conflictos:

- Resolver los conflictos.
- Agregar los archivos:

```bash
git add .
```

- Finalizar el merge:

```bash
git commit
```

(Si no hay conflictos, Git hará el commit automáticamente.)

## 5. Subir la rama main

```bash
git push origin main
```

## Verificar el resultado

Ver las ramas:

```bash
git branch
```

Ver el historial:

```bash
git log --oneline --graph --all
```