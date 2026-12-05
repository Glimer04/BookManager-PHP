# BookManager - Sistema de Gestión de Librería 📚

**BookManager** es una aplicación web completa desarrollada como proyecto final para la asignatura Laboratorio de Lenguaje de Programación III. El sistema permite la gestión integral del inventario de libros (Títulos) y la red de distribución (Tiendas) mediante un panel de administración moderno y funcional.

## 🚀 Características Principales

- **Dashboard Interactivo:** Panel principal con contadores automáticos de tiendas y títulos conectados a la base de datos.
- **CRUD de Tiendas:** Crear, leer, actualizar y eliminar sucursales con sus respectivos datos (ID, nombre, dirección, ciudad, etc.).
- **CRUD de Títulos:** Gestión de libros con un menú desplegable dinámico que carga las editoriales (Publicadores) directamente desde la base de datos.
- **Seguridad:** Uso exclusivo de PDO con **Sentencias Preparadas** para prevenir ataques de inyección SQL.
- **Validaciones:** Control de campos obligatorios y validación de precios negativos en el lado del servidor (PHP).
- **Diseño Responsivo:** Interfaz adaptada a dispositivos móviles y computadoras utilizando Bootstrap 5 y FontAwesome para los iconos.

## 🛠️ Tecnologías Utilizadas

- **Backend:** PHP 8.x (Programación Orientada a Objetos)
- **Base de Datos:** MySQL (PDO)
- **Frontend:** HTML5, Bootstrap 5, FontAwesome
- **Servidor de Producción:** InfinityFree

## ⚙️ Arquitectura del Proyecto

El sistema sigue un patrón de arquitectura en capas (MVC simplificado):

- **Configuración (`config/`):** Clase de conexión a la base de datos. *(Nota: Las credenciales reales han sido excluidas por seguridad usando `.gitignore`)*.
- **Modelos (`models/`):** Clases `Tienda` y `Titulo` con lógica de negocio y sentencias SQL.
- **Vistas (`views/`):** Formularios y tablas en Bootstrap.
- **Componentes (`includes/`):** Header y Footer compartidos para mantener el código DRY (Don't Repeat Yourself).

## 🌐 Despliegue (Demo en Vivo)

Puedes visitar el proyecto funcionando en producción en el siguiente enlace:
👉 **[http://bookmanager-lpiii.rf.gd](http://bookmanager-lpiii.rf.gd)**

## 👩‍💻 Autora

- **Glimer Méndez** - *Desarrollo completo* 

---
*Este proyecto fue desarrollado con fines académicos.*
