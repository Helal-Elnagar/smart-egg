<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Smaregg Project Documentation

This document provides step-by-step instructions for installing, deploying, and configuring the Smaregg application.

## Prerequisites

Ensure your server or development environment meets the following requirements:

- **PHP**: >= 8.3
- **Composer**: Latest version
- **Node.js & NPM**: Latest LTS version
- **Database**: MySQL, MariaDB, or PostgreSQL
- **Web Server**: Nginx or Apache

## Installation (Local Development)

Follow these steps to set up the project locally:

1.  **Clone the Repository**
    ```bash
    git clone <repository_url>
    cd smaregg
    ```

2.  **Install PHP Dependencies**
    ```bash
    composer install
    ```

3.  **Install Frontend Dependencies**
    ```bash
    npm install
    ```

4.  **Environment Configuration**
    Copy the example environment file and configure it:
    ```bash
    cp .env.example .env
    ```
    Update the `.env` file with your database credentials and other settings:
    ```ini
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=smaregg
    DB_USERNAME=root
    DB_PASSWORD=
    ```

5.  **Generate Application Key**
    ```bash
    php artisan key:generate
    ```

6.  **Run Migrations & Seeders**
    Set up the database structure and default data:
    ```bash
    php artisan migrate --seed
    ```

7.  **Build Frontend Assets**
    ```bash
    npm run build
    ```

8.  **Link Storage**
    Create the symbolic link for public file storage:
    ```bash
    php artisan storage:link
    ```

9.  **Start Local Server**
    ```bash
    php artisan serve
    ```

## Deployment (Production)

For production environments, follow the installation steps above, then perform these additional optimizations:

1.  **Directory Permissions**
    Ensure the web server (e.g., `www-data`) has write access to storage and cache directories:
    ```bash
    chmod -R 775 storage bootstrap/cache
    chown -R www-data:www-data storage bootstrap/cache
    ```

2.  **Optimize Configuration**
    Cache config, routes, and views for better performance:
    ```bash
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    ```

3.  **Web Server Configuration**
    Point your web server document root to the `public` directory.

## Cron Jobs & Scheduling

The application uses Laravel's task scheduler to handle background tasks such as auction expiration.

### 1. Setup the Scheduler
Add the following Cron entry to your server to run the Laravel scheduler every minute:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

### 2. Scheduled Tasks
The following jobs are automatically scheduled by the application:

-   **CancelExpiredAuctionsJob**:
    -   **Frequency**: Runs dynamically based on the `auction_offer_timeout_hours` setting (in minutes).
    -   **Purpose**: Cancels auctions that have been waiting for offers longer than the allowed time.

-   **CancelUnacceptedAuctionsJob**:
    -   **Frequency**: Runs dynamically based on the `auction_acceptance_timeout_hours` setting (in minutes).
    -   **Purpose**: Cancels auctions that have been waiting for offer acceptance longer than the allowed time.

## Queues

This application uses queues to handle background processing, such as sending notifications and processing jobs.

### 1. Configuration
Ensure your `.env` file is configured to use a queue driver (e.g., `database` or `redis`):

```ini
QUEUE_CONNECTION=database
```

### 2. Running the Queue Worker
You need to keep a queue worker running to process jobs. In production, use a process monitor like **Supervisor**.

**Manual Run (for testing):**
```bash
php artisan queue:work --tries=3 --timeout=90
```

**Supervisor Configuration Example:**
Create a file at `/etc/supervisor/conf.d/smaregg-worker.conf`:

```ini
[program:smaregg-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path-to-your-project/artisan queue:work database --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path-to-your-project/storage/logs/worker.log
stopwaitsecs=3600
```

After creating the configuration:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start smaregg-worker:*
```

## Troubleshooting

-   **Logs**: Check `storage/logs/laravel.log` for application errors.
-   **Auction Logs**: Specific logs for auction cancellations are found in `storage/logs/auction_cancel-{date}.log`.
