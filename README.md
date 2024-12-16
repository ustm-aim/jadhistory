# JAD HISTORY

## Getting Started

### Project Requirements
- [XAMPP (V8.1.25)](https://www.apachefriends.org/index.html)
- [HeidiSQL]()
- [Composer](https://getcomposer.org/)
- [Postman](https://www.postman.com/downloads/)

> **_NOTE:_**
> 
> 1. Ensure XAMPP is installed before setting up Composer. This is important because Composer relies on PHP, which should be available in your system's PATH.
> 
> 2. Place your project folder inside the `htdocs` directory of your XAMPP installation. This directory is typically located at `C:\xampp\htdocs` on Windows. This will make the project accessible via a web server.

## Cloning the Project

To clone this project to your local machine, follow these steps:

1. Open your terminal (or command prompt).

2. Navigate to the directory where you want to store the project:
    ~~~bash
    cd /path/to/your/folder
    ~~~

3. Clone the repository by running the following command:
    ~~~bash
    git clone https://github.com/azlinliana/pbmr.git
    ~~~

4. Navigate to the project directory:
    ~~~bash
    cd pbmr
    ~~~


## Installation

After cloning the repository, follow these steps to install and set up the Laravel project:

### 1. Install PHP Dependencies

Use Composer to install the required PHP dependencies:
  ~~~bash
  composer install
  ~~~

### 2. Set Up Environment File
Copy the .env.example file to .env:
  ~~~bash
  cp .env.example .env
  ~~~

Open the .env file and update environment variables for database credentials for PBMR and EPEN:
  ~~~bash
  DB_CONNECTION=mysql
  DB_HOST=10.10.2.201
  DB_PORT=3306
  DB_DATABASE=jad
  DB_USERNAME=root
  DB_PASSWORD=P@ssw0rd
  ~~~

### 3. Generate Application Key

Laravel requires an application key to run correctly. Use the following command to generate the key:

  ~~~bash
  php artisan key:generate
  ~~~

This will generate a unique APP_KEY in your .env file. It should look something like this:

  ~~~bash
  APP_KEY=base64:your_generated_key_here
  ~~~

Copy and paste generated key to the .env file.

### 4. Run Migrations
After installing Xampp, you need to create new database in phpMyAdmin named 'pbmr':

To set up the database, run the following migration command:
  ~~~bash
  php artisan migrate
  ~~~

### 5. Start the Development Server
  ~~~bash
  php artisan serve
  ~~~

  This project will be served at [http://127.0.0.1:8000]
