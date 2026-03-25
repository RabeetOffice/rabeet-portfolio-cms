# Rabeet's Portfolio Website

This project is a personal portfolio website for Rabeet Ahmed, a Full Stack Designer & Web Developer. It showcases his skills, services, projects, and client testimonials.

## Project Structure

The project follows a standard PHP structure:

-   `.htaccess`: Apache server configuration.
-   `index.php`: The main entry point and homepage.
-   `assets/`: Contains all static files.
    -   `css/style.css`: Main stylesheet.
    -   `js/main.js`: Main JavaScript file for client-side interactions.
    -   `images/`: Contains all the images used in the project.
-   `includes/`: Contains reusable PHP code and configuration.
    -   `config.php`: For site-wide configuration variables like name, description, and social links.
    -   `functions.php`: Includes helper functions for rendering components (e.g., service cards, project cards).
    -   `header.php`: The HTML header, including metadata and navigation.
    -   `footer.php`: The HTML footer, including script includes and closing tags.
    -   `sidebar.php`: The sidebar navigation component.

## Getting Started

To get this project up and running on your local machine, follow these steps:

1.  **Prerequisites**: Make sure you have a local server environment with PHP, such as [XAMPP](https://www.apachefriends.org/index.html), [WAMP](https://www.wampserver.com/en/), or [MAMP](https://www.mamp.info/en/windows/).

2.  **Installation**:
    -   Clone this repository or download the files into your server's web directory (e.g., `htdocs` in XAMPP).
    -   Navigate to `http://localhost/rabeet/` (or the folder name you used) in your browser.

## Configuration

You can customize the website's core information by editing the `includes/config.php` file. This file contains settings for:
-   Site name and description.
-   Contact email and location.
-   Social media links (LinkedIn, GitHub, etc.).
