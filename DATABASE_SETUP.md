# ThumbLab - Database Setup Commands

## 🗄️ **DATABASE SETUP COMMANDS**

### Prerequisites
Make sure you have MySQL running and create the database:
```sql
CREATE DATABASE thumblab;
```

### Laravel Migration Commands
```bash
# Run all migrations (creates tables)
php artisan migrate

# Check migration status
php artisan migrate:status

# Rollback if needed
php artisan migrate:rollback

# Fresh migration (drops all tables and recreates)
php artisan migrate:fresh
```

### Seed Sample Data (Optional)
```bash
# Create a seeder
php artisan make:seeder ThumbLabSeeder

# Run seeders
php artisan db:seed
```

---

## 📊 **TABLES THAT WILL BE CREATED**

1. **users** - User accounts and authentication
2. **plans** - Subscription plans (Free, Basic, Pro)
3. **subscriptions** - Active user subscriptions
4. **credits_wallets** - User credit balances
5. **payments** - Payment history and transactions
6. **prompts** - AI prompt templates
7. **generations** - Thumbnail generation history
8. **favorites** - User's favorite generations
9. **support_tickets** - Customer support system
10. **settings** - Application configuration

---

## 🎯 **VERIFICATION COMMANDS**

After migration, verify your setup:
```bash
# Check if tables exist
php artisan tinker
>>> \DB::table('users')->count()
>>> \DB::table('plans')->count()

# Test model relationships
>>> $user = App\Models\User::first()
>>> $user->creditWallet
```

---

## 🔧 **TROUBLESHOOTING**

### Common Issues:

**1. Database Connection Error**
- Check `.env` database credentials
- Ensure MySQL is running
- Verify database exists

**2. Migration Fails**
- Check for duplicate table names
- Ensure proper permissions
- Review error logs

**3. Foreign Key Constraints**
- Run migrations in correct order (already handled)
- Check referenced tables exist

---

## 🚀 **NEXT STEP AFTER DATABASE**

Once database is set up:
1. ✅ Database migrations complete
2. ▶️ **Create API controllers** (see MISSING_CONTROLLERS.md)
3. ▶️ **Test API endpoints**
4. ▶️ **Build frontend pages**
5. ▶️ **Deploy to production**

**Your ThumbLab foundation is solid! Time to build the controllers.** 🎨