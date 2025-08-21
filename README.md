# 🩺 Sistema de Gestión Médica

este proyecto es un sistema que ayuda agendar citas para pacientes para ayudar que tipos de problemas pueden tener en su cuerpo 

##  Cómo iniciar el proyecto

Sigue estos pasos para levantar el entorno de desarrollo correctamente:

### 1. Activar estilos con Vite

```bash
npm run dev
Este comando inicia Vite, lo cual permite que los estilos de las vistas se carguen correctamente.

Este comando inicia Vite, lo cual permite que los estilos de las vistas se carguen correctamente.

2. Ejecutar migraciones
php artisan migrate

Este comando aplica todas las migraciones a la base de datos definida en el archivo .env.

3. Configurar el archivo .env
Asegúrate de que el archivo .env contenga la configuración correcta de tu base de datos. Las migraciones se aplicarán a la base que se defina aquí.

4. Sembrar la base de datos con roles y usuarios
php artisan db:seed --class=RolesAndUsersSeeder

Este comando crea los roles y usuarios iniciales. Si no se ejecuta, los correos y contraseñas no funcionarán correctamente.
👥 Usuarios creados por defecto
// Super Admin
Email: admin@example.com
Password: password
Rol: super-admin

// Paciente
Email: juan@example.com
Password: paciente123
Rol: paciente

// Estudiante
Email: ana@example.com
Password: estudiante123
Rol: estudiante

// Docente Médico
Email: luis@example.com
Password: docente123
Rol: docente-medico


5. Levantar el servidor Laravel
php artisan serve


Este comando activa el servidor local para visualizar el sistema en el navegador.

🧰 Tecnologías utilizadas
- Laravel
- Vite
- PHP
- MySQL
- TailwindCSS (si aplica)
📄 Licencia
Este proyecto está bajo la licencia MIT.

---

¿Quieres que le agregue una sección de "Contribuciones", "Demo en línea" o "Capturas de pantalla"? Puedo ayudarte a pulirlo aún más.

// Super Admin
Email: admin@example.com
Password: password
Rol: super-admin

// Paciente
Email: juan@example.com
Password: paciente123
Rol: paciente

// Estudiante
Email: ana@example.com
Password: estudiante123
Rol: estudiante

// Docente Médico
Email: luis@example.com
Password: docente123
Rol: docente-medico

5. Levantar el servidor Laravel
php artisan serve










