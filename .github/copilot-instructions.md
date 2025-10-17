# ThumbLab Project Instructions

This is a Laravel 11 SAAS application for AI-powered thumbnail generation.

## Technology Stack
- Backend: Laravel 11 (PHP 8.3+)
- Frontend: Vue.js 3 + Vite + Tailwind CSS
- Database: MySQL
- Queue: Redis
- Storage: AWS S3
- Authentication: Laravel Sanctum
- Payments: Stripe integration

## Development Guidelines
- Use Laravel best practices and conventions
- Implement proper API design with RESTful endpoints
- Follow security best practices for SAAS applications
- Use queues for AI image generation processing
- Implement proper error handling and logging

## Project Structure
- API routes in `routes/api.php`
- Vue components in `resources/js/components/`
- Laravel models with proper relationships
- Queue jobs for async processing
- Admin dashboard with RBAC

## Deployment Notes
- Environment variables for API keys and database
- Redis configuration for queues
- S3 bucket configuration
- SSL/HTTPS required for production