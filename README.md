# Back-end Developer Exam 2024

## Installation Instructions


1. **Clone the repository:**

   ```bash
   git clone https://github.com/pridoo/be_exam.git
   cd be_exam

2. **Install PHP dependencies using Composer:**

    composer install

3. **Install Node dependencies:**

    npm install

4. **Copy .env file and set up environment variables:**

    cp .env.example .env

    Note: Edit .env as needed, especially the database credentials.

5. **Generate application key:**

    php artisan key:generate

6. **Run migrations and seeders:**

    php artisan migrate --seed

7. **Build front-end assets:**

    npm run build

8. **For development, you can run:**

    npm run dev

9. **Serve the application:**

    php artisan serve


