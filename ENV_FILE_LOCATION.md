# Laravel .env File Location

## Location
The Laravel `.env` file is located in the **root directory** of your project:

```
C:\laragon\www\edithhouse\.env
```

## File Status
✅ **`.env` file exists** - Your environment configuration file is present

## Important Notes

### 1. `.env` File
- **Location**: Root directory (`C:\laragon\www\edithhouse\.env`)
- **Purpose**: Contains your actual environment variables and sensitive data
- **Status**: ✅ Exists
- **Git**: Ignored (not tracked in version control for security)

### 2. `.env.example` File
- **Location**: Root directory (`C:\laragon\www\edithhouse\.env.example`)
- **Purpose**: Template file showing what environment variables are needed
- **Status**: ✅ Created
- **Git**: Tracked (safe to commit, no sensitive data)

## Configuration

To configure your Laravel application, edit the `.env` file with your settings:

### Database Configuration
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Application Configuration
```env
APP_NAME="Edith House"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost
APP_TIMEZONE=Asia/Jakarta
```

## Security

⚠️ **Important**: 
- Never commit `.env` to version control
- The `.env` file contains sensitive information (database passwords, API keys, etc.)
- Always use `.env.example` as a template for new installations
- Keep your `.env` file secure and private

## Generating Application Key

If you need to generate a new application key:
```bash
php artisan key:generate
```

This will automatically update the `APP_KEY` in your `.env` file.

## File Structure

```
edithhouse/
├── .env              ← Your actual environment file (exists)
├── .env.example      ← Template file (created)
├── .gitignore        ← .env is ignored here
├── app/
├── config/
└── ...
```

---

**Your `.env` file is located at the project root!** 📁

