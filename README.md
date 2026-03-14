# Workopia – Laravel Job Portal

Workopia is a job portal web application built with Laravel.
It allows users to browse job listings, bookmark jobs, and apply, while employers can post job openings.

---

## Features

* User Authentication
* Job Listings
* Bookmark Jobs
* Job Applications
* Employer Job Posting
* Company Logo Upload
* Test Data Seeder (Users, Jobs, Bookmarks, Applicants)

---

## Tech Stack

* **Backend:** Laravel
* **Database:** MySQL
* **Containerization:** Docker
* **Web Server:** Nginx
* **Language:** PHP

---

## Run the Project with Docker

### 1. Clone the repository

git clone https://github.com/yourusername/workopia.git

cd workopia

### 2. Start Docker containers

docker compose up -d --build

### 3. Install dependencies

docker compose exec php composer install

### 4. Run migrations

docker compose exec php php artisan migrate

### 5. Seed dummy data (optional)

docker compose exec php php artisan db:seed

### 6. Create storage link

docker compose exec php php artisan storage:link

---

## Access the Application

http://localhost

---

## Sample Data

Running the seeder will create:

* 10 Test Users
* Multiple Job Listings
* Bookmarked Jobs
* Job Applications

This helps quickly test the platform without manually creating data.

---

## Project Structure

* Laravel backend with MVC architecture
* Docker setup for PHP, MySQL, and Nginx
* Persistent MySQL data using Docker volumes

---

## Author

Klaus
Senior Software Engineer
