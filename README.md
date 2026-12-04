# Laravel Course Catalog — SENG 494 Assignment 2

A web application built with Laravel where students can browse available university courses and view details about each course's assigned instructor.

## Setup Instructions

1. Clone the repository and open the project folder:
   git clone https://github.com/Shadi-1/seng494-course-catalog.git
   
   cd seng494-course-catalog

3. Install PHP dependencies:
   composer install

4. Create the .env file and generate the application key:
   cp .env.example .env
   php artisan key:generate

5. Run database migrations and seed the sample instructors and courses:
   php artisan migrate --seed

6. Start the local server:
   php artisan serve
   Open http://127.0.0.1:8000/courses in your browser.

## Laravel Request Lifecycle

Every request to this Laravel application enters through public/index.php, which loads Composer's autoloader and initializes the framework. The HTTP Kernel processes the request through global middleware (for sessions, cookies, and CSRF protection) and boots the service providers. Next, the router matches the incoming URL against the routes in routes/web.php and sends it to the appropriate method in CourseController. The controller uses Eloquent models (Course and Instructor) to retrieve records from the SQLite database, passes that data into a Blade view to render the HTML, and returns the final HTTP response back to the user's browser.

## AI Tools Declaration

- Tool used: Gemini
- Purpose: Used for step-by-step guidance on Laravel Artisan commands, structuring Eloquent hasMany and belongsTo relationships, and reviewing Blade component syntax. All code was written, tested, and verified locally.
