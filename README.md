### Client-Server Week 02 - Laravel Setup

##  Introduction

# Overview of Laravel

Laravel is a PHP web application framework designed to make web application development easier and more organized. It provides features and tools for routing, database interaction, authentication, application structure, and other common web development tasks.

# Importance of Client-Server Technologies

Client-server technologies allow users and applications to communicate through a network. The client sends requests to a server, while the server processes those requests and returns responses. These technologies are important for developing modern web applications because they allow applications to provide dynamic content, process user requests, and interact with databases.

# Purpose of the Project

The purpose of this project is to demonstrate the installation and configuration of the development tools required for Laravel development and to create and run a basic Laravel application.

-----------------------------------------------------------------------

#  Objectives

At the end of this activity, the following objectives were achieved:

1. Install and configure PHP for Laravel development.
2. Install Composer and verify that it works correctly.
3. Install and configure Laravel.
4. Install and configure Git for version control.
5. Install and configure MySQL as the database management system.
6. Set up Visual Studio Code as the development environment.
7. Create and run a Laravel project.
8. Configure Laravel to connect to MySQL.
9. Customize the Laravel homepage.
10. Upload the completed project to a public GitHub repository.

-----------------------------------------------------------------------

#  Development Environment


  Operating System: Windows 11 PRO 
  PHP: 8.5.9
  Laravel: 5.31.1
  Composer: 2.10.2
  Git: 2.55.0
  MySQL: 8.4.11
  Visual Studio Code: 1.132.0

-----------------------------------------------------------------------

#  Project Structure

Laravel follows an organized directory structure where each folder has a specific purpose. The important folders used in this project are:

app/

The app/ folder contains the core application code. It includes important components such as controllers, models, and other classes that control the application's behavior and business logic.

routes/

The routes/ folder contains the application's URL and request routes. It defines what should happen when a user visits a particular URL or sends a request.

For example, routes/web.php contains routes for web pages.

resources/

The resources/ folder contains the application's frontend resources, such as Blade templates, CSS, and JavaScript files. Blade view files are commonly stored in:

resources/views/

These files determine what users see in the browser.

public/

The public/ folder contains files that are directly accessible by the web browser. It also contains Laravel's main entry point, index.php, which receives web requests and starts the Laravel application.

Images, compiled CSS, JavaScript, and other publicly accessible assets can also be stored here.

config/

The config/ folder contains Laravel's configuration files. These files control settings for different parts of the application, such as the database, mail, filesystem, application behavior, and other services.

Configuration values can also be controlled through the .env file.

database/

The database/ folder contains files related to the application's database structure and data. It includes:

Migrations — define and modify database tables.
Seeders — insert initial or sample data.
Factories — generate test or sample database records.

-----------------------------------------------------------------------

# Problems Encountered

During the installation and configuration of the Laravel development environment, several challenges were encountered:

1. Laravel Command Was Not Recognized

When trying to check the Laravel installer using:

```powershell
laravel --version
```

Windows initially displayed:

```text
'laravel' is not recognized as an internal or external command
```

This occurred because the Composer global `vendor\bin` directory was not properly recognized through the Windows PATH environment variable.

2. Missing PHP Extensions

While installing the Laravel dependencies through Composer, an error occurred because required PHP extensions were missing. Composer reported that the fileinfo extension was not enabled.

The error indicated that the PHP configuration file being used was:

```text
C:\php\php.ini
```

3. MySQL PDO Driver Was Missing

When running Laravel migrations with:

```powershell
php artisan migrate
```

Laravel initially returned:

```text
could not find driver
```

This occurred because the PHP PDO MySQL (`pdo_mysql`) extension was not enabled, preventing Laravel from connecting to MySQL.

4. MySQL Authentication Error

After enabling the MySQL driver, another error occurred:

```text
Access denied for user 'root'@'localhost' (using password: NO)
```

Laravel was attempting to connect to MySQL without the correct root password because the database credentials in the `.env` configuration were not properly configured.

These challenges required checking the PHP configuration, Windows PATH settings, Composer configuration, and Laravel's `.env` database configuration before the project could run successfully.

-----------------------------------------------------------------------

# Solutions

The problems encountered during the installation and configuration of the Laravel development environment were resolved through the following steps:

1. Laravel Command Was Not Recognized

The Laravel installer was successfully installed through Composer, but the `laravel` command was not initially recognized.

The Composer global binary directory was identified using:

```powershell
composer global config bin-dir --absolute
```

This returned:

```text
C:\Users\ADMIN\AppData\Roaming\Composer\vendor\bin
```

The directory was then added to the Windows **PATH environment variable**. After updating the PATH and reopening the terminal, the Laravel installer could be accessed using:

```powershell
laravel --version
```

This confirmed that the Laravel Installer was working correctly.

---

2. Missing PHP Extensions

Composer reported that the PHP `fileinfo` extension was missing.

The PHP configuration file being used by the command-line PHP was identified as:

```text
C:\php\php.ini
```

The required extension was enabled in `php.ini`. PHP was then restarted/reloaded by opening a new terminal session, and the configuration was verified.

This allowed Composer to install the Laravel dependencies successfully.

---

3. MySQL PDO Driver Was Missing

When running:

```powershell
php artisan migrate
```

Laravel initially returned:

```text
could not find driver
```

The problem was solved by enabling the **PDO MySQL extension** in:

```text
C:\php\php.ini
```

After enabling the extension, the terminal was reopened and Laravel was able to recognize the MySQL driver.

The migration command could then proceed to the MySQL connection stage.

---

4. MySQL Authentication Error

After the PDO MySQL driver was enabled, Laravel returned:

```text
Access denied for user 'root'@'localhost' (using password: NO)
```

This meant that Laravel was attempting to connect to MySQL without the correct password.

The `.env` file was updated with the correct database configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hello_laravel
DB_USERNAME=root
DB_PASSWORD=YOUR_MYSQL_PASSWORD
```

The Laravel configuration cache was then cleared using:

```powershell
php artisan config:clear
```

After correcting the database credentials, the migration was run again:

```powershell
php artisan migrate
```

Laravel was then able to connect to the MySQL database and execute the database migrations successfully.

-----------------------------------------------------------------------

#   Reflection


This activity helped me understand the complete process of setting up a Laravel development environment and creating a basic client-server web application. I learned how different development tools work together, including PHP as the programming language, Composer as the PHP dependency manager, Laravel as the web application framework, MySQL as the database management system, Git for version control, and Visual Studio Code as the development environment. I also learned how Laravel organizes an application into different folders such as `app/`, `routes/`, `resources/`, `public/`, `config/`, and `database/`.

One of the most challenging parts of the activity was configuring the development environment correctly. I encountered problems where the Laravel command was not recognized because the Composer global binary directory was not properly available through the PATH environment variable. I also encountered missing PHP extensions, including the `fileinfo` and `pdo_mysql` extensions. Another challenge occurred when Laravel could not connect to MySQL because the database credentials in the `.env` file were not configured correctly. Solving these problems taught me the importance of carefully reading error messages and checking configuration files when troubleshooting.

Laravel is important in client-server development because it provides a structured framework for building web applications that can process client requests, communicate with databases, and return responses to users. Instead of building every feature from scratch, developers can use Laravel's built-in tools for routing, database operations, views, and application organization. This makes development more efficient and helps maintain a consistent project structure.

The knowledge I gained from this activity will be useful in future software development projects because I now have practical experience setting up a development environment, configuring a database connection, creating a Laravel application, and using Git for version control. I also learned that successful software development involves more than writing code; it requires proper configuration, troubleshooting, documentation, and organization. These skills will help me become more confident when developing larger client-server applications and working on projects that require collaboration and version control.

-----------------------------------------------------------------------

#   References

Composer. (n.d.). *Composer: Dependency manager for PHP*. https://getcomposer.org/

Git. (n.d.). *Git documentation*. https://git-scm.com/doc

Laravel. (n.d.). *Laravel documentation*. https://laravel.com/docs

PHP Documentation Group. (n.d.). *PHP manual*. https://www.php.net/docs.php