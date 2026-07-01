INFORME TÉCNICO DEL PROYECTO
Sistema de Gestión de Contrataciones iTECH
1. Introducción
El presente informe técnico describe el desarrollo del sistema web iTECH Contrataciones, una aplicación orientada a la gestión y administración de información de colaboradores, perfiles laborales e historial de cargos.
El sistema permite registrar datos personales del colaborador, administrar información laboral, controlar cambios de puesto mediante historial, validar la integridad de información sensible y generar reportes con exportación de datos.
El proyecto fue desarrollado aplicando buenas prácticas de programación, utilizando arquitectura MVC (Modelo-Vista-Controlador), programación orientada a objetos, conexión con base de datos MySQL y mecanismos de seguridad mediante firma digital con OpenSSL.

2. Objetivo General
Desarrollar un sistema web que permita gestionar de forma organizada la información de colaboradores y sus perfiles laborales, garantizando integridad, seguridad y facilidad de consulta mediante reportes y exportación de información.

3. Objetivos Específicos
•	Registrar información personal de colaboradores. 
•	Gestionar datos laborales como cargo, salario, planilla y fechas laborales. 
•	Mantener historial de cargos mediante promociones laborales. 
•	Implementar validaciones y sanitización de datos. 
•	Proteger información sensible mediante firma digital OpenSSL. 
•	Generar reportes de colaboradores. 
•	Permitir exportación de información hacia archivos Excel. 
•	Organizar el código utilizando arquitectura MVC. 

4. Tecnologías utilizadas
Lenguajes
•	PHP 8.x 
•	HTML5 
•	CSS3 
•	SQL 
Base de Datos
•	MySQL / MariaDB 
•	phpMyAdmin 
Librerías
•	PHPSpreadsheet 
Utilizada para la generación de archivos Excel.
Seguridad
•	OpenSSL 
•	Firma digital de datos sensibles. 
________________________________________
5. Arquitectura del Sistema
El sistema fue desarrollado utilizando el patrón MVC.
La arquitectura se divide en:
ITECH_CONTRATACIONES

│
├── app
│
│   ├── config
│   │      Conexion.php
│
│   ├── controllers
│   │      ColaboradorController.php
│   │      PromocionController.php
│
│   ├── models
│   │      Colaborador.php
│
│   └── validators
│          Validation.php
│          Sanitizacion.php
│
├── views
│      formulario.php
│      reporte.php
│      promocion.php
│
├── exports
│      excel.php
│
├── security
│      firma.php
│
└── assets
       style.css

6. Descripción de módulos
6.1 Módulo de Registro de Colaborador
Permite ingresar información:
•	Documento de identificación 
•	Nombre 
•	Apellido 
•	Edad 
•	Tipo de sangre 
•	Sexo 
•	Nacionalidad 
•	Ruta 
•	Correo 
•	Celular 
El sistema procesa la información antes de almacenarla aplicando:
•	Validación 
•	Limpieza de datos 
•	Conversión de nombres a formato título 
Ejemplo:
Entrada:
juan perez
Transformación:
Juan Perez

6.2 Módulo de Perfil Laboral
Permite almacenar información relacionada con el historial laboral:
•	Puesto 
•	Salario 
•	Planilla 
•	Fecha de inicio 
•	Fecha final 
•	Estado del cargo 
•	Motivo de baja 
Cada colaborador puede tener múltiples perfiles laborales.
Ejemplo:
Colaborador

        |
        |
        N

Perfiles laborales

Cargo anterior
Activo = 0

Cargo actual
Activo = 1

6.3 Módulo de Promoción Laboral
El sistema permite registrar promociones.
Proceso:
1.	Desactiva el cargo actual. 
2.	Coloca fecha final. 
3.	Crea un nuevo perfil laboral. 
4.	Marca el nuevo cargo como activo. 
Ejemplo:
Antes:
Programador Junior
Activo = 1
Después:
Programador Junior
Activo = 0


Ingeniero Senior
Activo = 1
Esto permite conservar el historial laboral.

7. Base de Datos
La base de datos contiene tablas principales:
colaboradores
Almacena información personal del empleado.
Campos principales:
•	ID colaborador 
•	Identidad 
•	Nombre 
•	Apellido 
•	Correo 
•	Celular 
________________________________________
perfiles_laborales
Guarda la información laboral.
Campos:
•	ID perfil 
•	Código empleado 
•	Cargo 
•	Salario 
•	Fecha inicio 
•	Fecha fin 
•	Estado activo 

Tablas catálogo
Permiten mantener información organizada:
Ejemplos:
•	Tipo de empleado 
•	Planilla 
•	Ocupaciones 
•	Rutas 
•	Sexo 

8. Seguridad del Sistema
Validación de datos
Se creó una clase:
Validation.php
con métodos estáticos para:
•	Validar correo 
•	Validar celular 
•	Campos obligatorios 

Sanitización de datos
Clase:
Sanitizacion.php
Funciones:
•	Eliminación de caracteres peligrosos 
•	Limpieza de entradas 
•	Conversión de texto a formato título 

9. Firma Digital OpenSSL
Para proteger datos sensibles se implementó firma digital.
Los datos firmados son:
•	Salario 
•	Código del empleado 
•	Tipo de empleado 
•	Planilla 
•	Ocupación 
•	Fecha inicio 
Proceso:
Datos laborales

        ↓

openssl_sign()

        ↓

Firma almacenada

        ↓

openssl_verify()

        ↓

Validación

El reporte muestra:
Datos correctos:
🟢 Integridad OK
Datos modificados:
🔴 Datos alterados

10. Reportes
El sistema genera reportes donde se muestran:
•	Datos del colaborador 
•	Información laboral 
•	Historial de cargos 
•	Estado de integridad 

11. Exportación Excel
Se implementó exportación utilizando:
PhpSpreadsheet
Permite generar archivos:
Reporte_Colaboradores.xlsx
Incluyendo:
•	Nombre 
•	Cargo 
•	Salario 
•	Planilla 
•	Fechas laborales 
________________________________________
12. Diseño del Sistema
Se implementó CSS personalizado.
Características:
•	Diseño moderno 
•	Formularios organizados 
•	Campos agrupados 
•	Diseño adaptable 
•	Interfaz amigable 

13. Pruebas realizadas
Se realizaron pruebas de:
✔ Registro de colaboradores
✔ Validación de correo
✔ Validación de celular
✔ Sanitización de nombres
✔ Registro laboral
✔ Promoción laboral
✔ Generación de reportes
✔ Exportación Excel
✔ Verificación de firma digital

14. Conclusión
El sistema iTECH Contrataciones permite administrar información de colaboradores y su historial laboral de forma segura y organizada.
La implementación de MVC, validaciones, sanitización, firma digital y reportes garantiza una solución estructurada, escalable y alineada con buenas prácticas de desarrollo de software.
El proyecto integra conocimientos de programación orientada a objetos, bases de datos, seguridad informática y desarrollo web.





 
 
 
 

