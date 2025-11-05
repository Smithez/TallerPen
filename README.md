# App Ciber - Catálogo de Cursos de Ciberseguridad

Este proyecto es una aplicación web PHP que ofrece un catálogo de cursos en línea sobre ciberataques y seguridad informática.

## Características

- Catálogo de cursos de ciberseguridad
- Enlaces a videos de YouTube para cada curso
- Sistema de autenticación de usuarios
- Panel de administración para gestionar cursos
- Base de datos MySQL para persistencia de datos

## Requisitos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web Apache
- XAMPP (recomendado para desarrollo local)

## Instalación

1. Clona este repositorio en tu servidor web o en la carpeta `htdocs` de XAMPP:
   ```bash
   git clone https://github.com/TU_USUARIO/app-ciber.git
   ```

2. Importa la base de datos:
   - Inicia MySQL en XAMPP
   - La base de datos y tablas se crearán automáticamente al acceder por primera vez

3. Configura la base de datos:
   - Abre `config/database.php`
   - Modifica las credenciales si es necesario:
     ```php
     define('DB_SERVER', 'localhost');
     define('DB_USERNAME', 'root');
     define('DB_PASSWORD', '');
     define('DB_NAME', 'cyber_courses');
     ```

4. Accede a la aplicación:
   ```
   http://localhost/app-ciber/
   ```

## Estructura del Proyecto

```
app-ciber/
├── assets/           # Recursos estáticos
├── auth/             # Scripts de autenticación
│   ├── login.php
│   ├── logout.php
│   └── register.php
├── config/           # Configuración
│   └── database.php
├── css/             # Estilos CSS
│   └── style.css
├── includes/        # Componentes PHP
│   ├── add_courses.php
│   └── get_courses.php
└── js/             # JavaScript
    └── main.js
```

## Uso

1. Registro de Usuario:
   - Accede a "Registrarse"
   - Completa el formulario con tus datos
   - Inicia sesión con tu cuenta

2. Explorar Cursos:
   - Navega por el catálogo de cursos
   - Visualiza detalles y videos de cada curso
   - Marca cursos como favoritos (requiere sesión iniciada)

## Seguridad

- Contraseñas hasheadas con `password_hash()`
- Protección contra SQL injection usando prepared statements
- Validación de datos de entrada
- Control de acceso basado en sesiones

## Contribuir

1. Haz fork del proyecto
2. Crea una rama para tu característica (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## Licencia

Este proyecto está bajo la Licencia MIT - ver el archivo [LICENSE](LICENSE) para más detalles.