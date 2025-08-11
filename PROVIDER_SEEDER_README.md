# Server Provider Seeder

This seeder populates the `server_providers` table with comprehensive provider data from various categories including cloud hosting, domain registrars, and traditional web hosting providers.

## 🚀 Features

### Provider Categories Included:

1. **Cloud Hosting Providers**
   - Amazon Web Services (AWS)
   - Google Cloud Platform (GCP)
   - Microsoft Azure
   - DigitalOcean
   - Linode
   - Vultr
   - Heroku
   - Vercel
   - Netlify

2. **Traditional Web Hosting**
   - Bluehost
   - HostGator
   - GoDaddy
   - Namecheap
   - SiteGround
   - A2 Hosting
   - InMotion Hosting
   - DreamHost
   - Hostinger
   - GreenGeeks

3. **Domain Registrars**
   - Google Domains
   - Cloudflare Registrar
   - Hover
   - Porkbun
   - Namesilo
   - Uniregistry

4. **Managed WordPress Hosting**
   - WP Engine
   - Kinsta
   - Flywheel
   - Pressable

5. **Enterprise Hosting**
   - Rackspace
   - OVHcloud
   - Hetzner
   - Scaleway

6. **CDN and Edge Computing**
   - Cloudflare
   - Fastly
   - Akamai

7. **Email Hosting**
   - Google Workspace
   - Microsoft 365
   - Zoho Mail

8. **Database Hosting**
   - MongoDB Atlas
   - PlanetScale
   - Supabase

9. **Additional Cloud Providers**
   - IBM Cloud
   - Oracle Cloud
   - Alibaba Cloud
   - Tencent Cloud

## 📋 Installation and Usage

### Method 1: Using Artisan Command

```bash
# Seed providers for all companies
php artisan servermanager:seed-providers

# Seed providers for a specific company
php artisan servermanager:seed-providers --company-id=1
```

### Method 2: Using Database Seeder

```bash
# Run the seeder directly
php artisan db:seed --class="Database\Seeders\Modules\ServerManager\Database\Seeders\ServerProviderSeeder"
```

### Method 3: Programmatic Usage

```php
use Database\Seeders\Modules\ServerManager\Database\Seeders\ServerProviderSeeder;

// Seed for all companies
$seeder = new ServerProviderSeeder();
$seeder->run();

// Seed for specific company
$seeder->seedProvidersForCompany($companyId);
```

## 📊 Provider Data Structure

Each provider includes:

```php
[
    'name' => 'Provider Name',
    'url' => 'https://provider-website.com',
    'type' => 'domain|hosting|both',
    'description' => 'Detailed description of services',
    'status' => 'active|inactive',
    'company_id' => 1,
    'created_by' => 1,
    'updated_by' => 1,
]
```

### Provider Types:

- **domain**: Domain registration services only
- **hosting**: Web hosting services only  
- **both**: Both domain and hosting services

## 🔧 Customization

### Adding New Providers

To add new providers, edit the `ServerProviderSeeder.php` file and add entries to the `$providers` array:

```php
[
    'name' => 'Your Provider Name',
    'url' => 'https://your-provider.com',
    'type' => 'hosting', // or 'domain' or 'both'
    'description' => 'Description of your provider services',
    'status' => 'active',
],
```

### Modifying Existing Providers

You can modify the existing provider data by editing the seeder file. The seeder uses `insert()` method, so running it multiple times will create duplicate entries. To update existing providers, you may need to:

1. Clear existing providers first
2. Run the seeder again

```php
// Clear existing providers for a company
DB::table('server_providers')->where('company_id', $companyId)->delete();

// Then run the seeder
$seeder->seedProvidersForCompany($companyId);
```

## 🗄️ Database Schema

The seeder populates the `server_providers` table with the following structure:

```sql
CREATE TABLE server_providers (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_id INT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    url VARCHAR(255) NULL,
    type ENUM('domain', 'hosting', 'both') DEFAULT 'both',
    description TEXT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_by INT UNSIGNED NULL,
    updated_by INT UNSIGNED NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    
    FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
);
```

## 🔍 Verification

After running the seeder, you can verify the data:

```sql
-- Check total providers
SELECT COUNT(*) as total_providers FROM server_providers;

-- Check providers by type
SELECT type, COUNT(*) as count 
FROM server_providers 
GROUP BY type;

-- Check providers by company
SELECT company_id, COUNT(*) as count 
FROM server_providers 
GROUP BY company_id;
```

## 🚨 Important Notes

1. **Multi-tenant Support**: The seeder creates providers for all companies in the system
2. **Duplicate Prevention**: Running the seeder multiple times will create duplicate entries
3. **Company Isolation**: Each company gets its own set of providers
4. **Default Admin**: Providers are created with `created_by` and `updated_by` set to user ID 1

## 🛠️ Troubleshooting

### Common Issues:

1. **Foreign Key Errors**: Ensure the `companies` and `users` tables exist and have data
2. **Permission Errors**: Make sure you have database write permissions
3. **Duplicate Entries**: Clear existing providers before re-running the seeder

### Error Handling:

The seeder includes error handling and will display informative messages:

```bash
# Success message
Server providers seeded successfully!

# Error message
Error seeding providers: [error details]
```

## 📈 Statistics

The seeder includes approximately **50+ providers** across all categories:

- **Cloud Hosting**: 9 providers
- **Traditional Hosting**: 10 providers  
- **Domain Registrars**: 6 providers
- **WordPress Hosting**: 4 providers
- **Enterprise Hosting**: 4 providers
- **CDN Services**: 3 providers
- **Email Hosting**: 3 providers
- **Database Hosting**: 3 providers
- **Additional Cloud**: 4 providers

## 🤝 Contributing

To add more providers or improve the seeder:

1. Edit the `ServerProviderSeeder.php` file
2. Add new providers to the `$providers` array
3. Test the seeder with a specific company ID
4. Update this README with new provider information

## 📞 Support

For issues or questions about the provider seeder:

- Check the error messages for specific issues
- Verify database connectivity and permissions
- Ensure all required tables exist
- Contact the development team for assistance 
