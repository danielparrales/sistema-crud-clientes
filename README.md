Tarea:
 Gestión de Clientes - Sistema CRUD
Sistema desarrollado para la administración centralizada de la base de datos de clientes de un emprendimiento.  

Autor
Jose Daniel Parrales Vargas

 Descripción del Proyecto
Este sistema permite gestionar la información de los clientes mediante operaciones CRUD (Crear, Leer, Actualizar y Eliminar). Ha sido diseñado para centralizar datos como nombres, correos electrónicos y otros detalles de contacto, facilitando la comunicación y el seguimiento comercial. 
 Problema que resuelve
Anteriormente, el emprendimiento llevaba el control de clientes de forma manual o en hojas dispersas, lo que causaba pérdida de información y dificultad para actualizar los datos. Este sistema automatiza el proceso, permitiendo búsquedas rápidas y una edición segura de los registros. 

Tecnologías utilizadas
•	Framework:* Laravel 12
•	Lenguaje:* PHP 8.4
•	Base de Datos:* SQLite (archivo database.sqlite)
•	Frontend:* Blade, Tailwind CSS 
•	 Funcionalidades de Clientes

El módulo permite:
•	Registrar Clientes:* Formulario para añadir nuevos usuarios a la base de datos.
•	Listar Clientes:* Tabla general con la información de todos los registros actuales.
•	Editar Datos:* Opción para actualizar información existente de forma sencilla.
•	Eliminar Registros:* Capacidad para remover clientes de la gestión.

Capturas del módulo de Clientes

 


Instalación y ejecución
 1. Clonar el repositorio.
 2. Instalar dependencias: `composer install`. 
3. Migrar Base de Datos:** `php artisan migrate`. 
4. Iniciar Servidor: `php artisan serve`.
