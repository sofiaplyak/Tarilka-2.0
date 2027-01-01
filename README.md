## Tarilka  2.0

![Project Logo](https://github.com/sofiaplyak/Tarilka-2.0/blob/main/branding/tarilka.png)



## Badges


![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![CSS](https://img.shields.io/badge/CSS-663399?logo=css&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&logoColor=black)
![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap%205-7952B3?logo=bootstrap&logoColor=white)



## Table of Contents

Here's how I've organized my README:

-  [Project Overview](#tarilka-20)
- [Hosting](#hosting)
- [Pages and their Features](#pages-and-their-features)
- [Screenshots](#-screenshots)
- [Built With](#built-with)
- [Project Structure](#project-structure)
- [Database](#database)
- [Documentation](#documentation)
- [Running the Project](#running-the-project)



# Tarilka 2.0

This repository consists of files that create a working website for previously created catering business Tarilka. Previously, I just had branding and interactive prototype done, whereas this project is the actual finished product.


## Hosting
You can easily access my website through this website, I used InfinityFree hosting platform
[Demo Site](https://tarilochka.infinityfree.io/index.php)


## Pages and their Features

- **Home Page**: Home page introducing the business and what it offers. Also, users can create or login to their accounts here.
- **Menu Page**: Offers a catalogue style dishes which can be ordered by category, availability and exclude allergens. At the top, there are cart which will show all of the saved dishes and can bring users to the booking page. 
- **Booking Page**: Booking page will show the saved items and requires the user to fill the form to book the event. If the booking is successful, it will show modal with confirmation.
- **User Account Page**: page that lists all of the previously made bookings and their status.
- **Additional Feature**: website also offers dark/light mode which can be toggled at every page, on the Menu page there is a function from bottom-to-top to make the user experience easier. On user account page I added as well a feature to choose the avatar.



## 📸 Screenshots

<table>
  <tr>
    <td><img src="https://github.com/sofiaplyak/Tarilka-2.0/blob/main/branding/tarilka_home.jpeg" /></td>
     <td><img src="https://github.com/sofiaplyak/Tarilka-2.0/blob/main/branding/tarilka_menu.jpeg" /></td>
    <td><img src="https://github.com/sofiaplyak/Tarilka-2.0/blob/main/branding/tarilka_booking.jpeg" /></td>
     <td><img src="https://github.com/sofiaplyak/Tarilka-2.0/blob/main/branding/tarilka_user.jpeg" /></td>
  </tr>
  
</table>


## Built With

- PHP
- Bootstrap 5
- CSS and JavaScript
- MySQL database


## Project structure
 
| Path | Purpose |
|---|---|
| `index.php` | Home page |
| `tarilkaMenu.php` | Menu page |
| `book.php` | Booking page |
| `cart_codes/` | Cart logic |
| `js/` | Scripts, including `cartFunctions.js`, `tarilkaMenu.js` and `utils.js` |
| `css/styles.css` | Site styles |

## Database
 
| Table | Contents |
|---|---|
| `users` | User accounts |
| `menu_items` | Dishes on the menu |
| `services` | Catering services |
| `bookings` | Booking records |
| `booking_items` | Items included in each booking |

## Documentation

To read about more Tarilka branding, I included brand book:
[Brand Book](https://github.com/sofiaplyak/Tarilka-2.0/blob/main/branding/brand%20book.pdf)

## Running the project
To see it, you can just follow the demo link because I am hosting the website, but if you are interested to run it on your machine:
1. Copy the project files to a web server that supports PHP.
2. Create the `tarilka_db` database with the tables listed above.
3. Enter your database connection details in `db_connect.php`.
4. Open `index.php` in a browser.



Made by sofiaplyak ❤️ 
