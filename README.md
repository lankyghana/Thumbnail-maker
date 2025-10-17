# thumbnail maker - AI-Powered Thumbnail Generation SAAS

thumbnail maker is a friendly SAAS platform for AI-powered thumbnail and banner generation. Create eye-catching thumbnails quickly using AI-driven templates and styles.

## Features

### User Features
- 🎨 AI-powered thumbnail generation
- 📋 Pre-built prompt templates for different platforms (YouTube, Fiverr, Instagram)
- 🎯 Multiple generation styles and customization options
- ⭐ Favorites system for saving generated images
- 💳 Flexible pricing with credits and subscriptions
- 📱 Responsive web interface
- 🌍 Multi-language support
- 📞 Support ticket system

### Admin Features
- 👥 User management and analytics
- 📝 Prompt template management
- 💰 Payment and subscription management
- 🎫 Support ticket management
- 📊 Revenue and usage analytics
- ⚙️ System settings and configuration

## Technology Stack

- **Backend**: Laravel 11 (PHP 8.3+)
- **Frontend**: Vue.js 3 + Vite + Tailwind CSS
- **Database**: MySQL
- **Queue**: Redis
- **Storage**: AWS S3
- **Authentication**: Laravel Sanctum
- **Payments**: Stripe (with pluggable gateway system)
- **AI**: OpenAI/Stable Diffusion APIs

## Installation

### Prerequisites
- PHP 8.3+
- Composer
- Node.js 18+
- MySQL
- Redis
- AWS S3 bucket

### Setup Steps

1. **Clone the repository**
```bash
git clone https://github.com/lankyghana/Thumbnail-maker.git
cd thumbnail-maker
```

2. **Install PHP dependencies**
```bash
composer install
```

3. **Install Node.js dependencies**
```bash
npm install
```

4. **Environment configuration**
```bash
cp .env.example .env
php artisan key:generate
```

5. **Configure environment variables**
Edit `.env` file with your settings:
```env
DB_DATABASE=thumbnail_maker
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

REDIS_HOST=127.0.0.1
REDIS_PORT=6379

AWS_ACCESS_KEY_ID=your_aws_key
AWS_SECRET_ACCESS_KEY=your_aws_secret
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=your_s3_bucket

STRIPE_KEY=your_stripe_publishable_key
STRIPE_SECRET=your_stripe_secret_key
STRIPE_WEBHOOK_SECRET=your_stripe_webhook_secret

OPENAI_API_KEY=your_openai_api_key
```

6. **Database setup**
```bash
php artisan migrate
php artisan db:seed
```

7. **Build frontend assets**
```bash
npm run build
# or for development
npm run dev
```

8. **Start the application**
```bash
php artisan serve
```

9. **Start queue workers** (in separate terminal)
```bash
php artisan queue:work
```

## API Documentation

### Authentication
- `POST /api/auth/login` - User login
- `POST /api/auth/register` - User registration
- `POST /api/auth/logout` - User logout
- `GET /api/auth/user` - Get authenticated user

### Generation
- `POST /api/generate` - Create new thumbnail generation
- `GET /api/generations` - List user's generations
- `GET /api/generations/{id}` - Get specific generation
- `POST /api/generations/{id}/regenerate` - Regenerate thumbnail

### Prompts
- `GET /api/prompts` - List available prompt templates
- `GET /api/prompts/{id}` - Get specific prompt template

### Payments
- `POST /api/subscription/checkout` - Create subscription checkout
- `POST /api/credits/purchase` - Purchase credits
- `GET /api/payments` - List user payments

## Configuration

### AI Providers
Configure AI providers in `config/ai.php`:
```php
'providers' => [
    'openai' => [
        'api_key' => env('OPENAI_API_KEY'),
        'model' => 'dall-e-3',
    ],
    'stability' => [
        'api_key' => env('STABILITY_API_KEY'),
        'model' => 'stable-diffusion-xl',
    ],
],
```

### Payment Gateways
The system supports multiple payment gateways through a pluggable architecture. Current supported gateways:
- Stripe (primary)
- PayPal (planned)
- Paystack (planned)

### Queue Configuration
For production, use Horizon for queue monitoring:
```bash
php artisan horizon:install
php artisan horizon
```

## Development

### Running Tests
```bash
php artisan test
```

### Code Style
```bash
./vendor/bin/pint
```

### Frontend Development
```bash
npm run dev
```

## Deployment

### Production Checklist
- [ ] Set `APP_ENV=production`
- [ ] Configure SSL/HTTPS
- [ ] Set up queue workers with supervisor
- [ ] Configure Redis for caching and queues
- [ ] Set up S3 bucket with proper permissions
- [ ] Configure Stripe webhooks
- [ ] Set up monitoring and logging

### Docker Deployment
```bash
docker-compose up -d
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Submit a pull request

## License

This project is licensed under the MIT License - see the LICENSE file for details.

## Support

For support, email support@thumbnailmaker.com or create a support ticket through the admin dashboard.