## Comandos 
- composer install,
- npm install,
- cp .env.example .env    # en CMD: copy .env.example .env,
- php artisan key:generate,
- php artisan migrate --seed,
- php artisan storage:link,
- composer run dev

## Notas
- No incluye login, ya que el ejercicio no lo requiere.
- El salario depende del nivel del empleado.
- Se usa `fecha_contratacion` (en el enunciado aparece `fecha_contraracion`).
- Al eliminar un empleado se usa borrado lógico y su correo no se puede reutilizar.
