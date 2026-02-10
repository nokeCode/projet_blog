
```markdown
||| c:/xampp/htdocs/projet_blog/README.md | 1:1-89:1 |||
# FoodBlog Project

A dynamic web application for sharing and managing food recipes, built with PHP, MySQL, and Tailwind CSS.

## Description

FoodBlog is a web-based platform that allows users to:
- Share their favorite recipes with images
- Browse recipes by categories
- Create and manage their user accounts
- Search for specific recipes
- Manage their own recipe posts

## Technologies Used

- PHP 7.4+
- MySQL 5.7+
- Tailwind CSS 3.3
- JavaScript
- XAMPP Server

## Project Structure

```
projet_blog/
├── backend/
│   ├── affiche_image.php
│   ├── auth.php
│   ├── bk_ajout.php
│   ├── connexionBD.php
│   └── delete_recette.php
├── css/
│   ├── input.css
│   ├── output.css
│   └── tailwind.config.js
├── js/
│   ├── general.js
│   ├── home.js
│   └── upload_image.js
├── sql/
│   ├── DB_tables.sql
│   └── requet_image.sql
├── uploads/
│   └── [image files]
└── views/
    ├── header.php
    ├── footer.php
    ├── home.php
    ├── login.php
    ├── profile.php
    └── register.php
```

## Installation

1. Clone the repository to your XAMPP htdocs directory:
```bash
git clone [repository-url] c:/xampp/htdocs/projet_blog
```

2. Import the database:
- Start XAMPP and ensure MySQL service is running
- Open phpMyAdmin
- Create a new database named 'foodblog'
- Import the SQL file from `sql/DB_tables.sql`

3. Configure the database connection:
- Open `backend/connexionBD.php`
- Update the database credentials if needed:
```php

# cela varie selon le SGBD utiliser

$host = 'localhost';
$dbname = 'foodblog';
$username = 'root';
$password = '';
```

4. Install dependencies:
```bash
cd css
npm install
```

5. Compile Tailwind CSS:
```bash
npm run dev
```

## Usage

1. Start your XAMPP server (Apache and MySQL)
2. Access the application through your web browser:
```
http://localhost/projet_blog/
```

3. Register a new account or login with existing credentials
4. Start sharing and exploring recipes!

## Features

- User Authentication
  - Registration
  - Login/Logout
  - Profile Management

- Recipe Management
  - Create new recipes with images
  - Edit existing recipes
  - Delete recipes
  - Categorize recipes

- Recipe Browsing
  - View recipes by category
  - Search functionality
  - Image gallery with modal view

## Database Structure

The project uses the following main tables:
- `users`: Stores user information
- `categories`: Stores recipe categories
- `recettes`: Stores recipe details with foreign keys to users and categories

## Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Acknowledgments

- TailwindCSS for the UI components
- XAMPP for the development environment
- Contributors and maintainers
```

