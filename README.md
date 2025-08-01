# Server Manager Module

A comprehensive server management module for Worksuite CRM that combines hosting, domain, and provider management functionality with advanced DNS monitoring and server type categorization.

## 🚀 Features

### 🌐 Domain Management
- **Complete Domain Tracking**: Monitor domain registration, expiry dates, and renewal status
- **Live DNS Monitoring**: Real-time DNS record fetching and health checks
- **Provider Integration**: Link domains to providers with automatic URL population
- **DNS Health Checks**: Comprehensive DNS validation and issue detection
- **WHOIS Protection**: Track WHOIS protection status and registrar information
- **Auto-renewal Settings**: Manage domain auto-renewal preferences
- **Domain-Hosting Linking**: Link domains to their associated hosting services
- **DNS Record Types**: Support for A, AAAA, MX, CNAME, TXT, NS, SOA records
- **DNS Caching**: 1-hour cache for improved performance and reduced API calls

### 🖥️ Hosting Management
- **Complete Hosting Tracking**: Manage all your hosting services in one place
- **Provider Integration**: Link hosting to providers with automatic URL population
- **Server Type Classification**: 45+ predefined server types (Shared, VPS, Dedicated, Cloud, etc.)
- **Access Credentials**: Securely store and manage FTP, database, and control panel credentials
- **SSL Certificate Tracking**: Monitor SSL certificate expiry dates
- **Backup Management**: Track backup schedules and last backup dates
- **Cost Management**: Monitor monthly and annual hosting costs
- **Renewal Tracking**: Get alerts for upcoming hosting renewals
- **Server Location**: Track server locations and IP addresses

### 🏢 Provider Management
- **Comprehensive Provider Database**: 93+ pre-seeded providers across categories
- **Provider Categories**: Domain, Hosting, DNS & CDN, Cloud Hosting, Email Hosting
- **Provider Types**: Domain-only, Hosting-only, or Both services
- **Quick Provider Addition**: Add new providers directly from domain/hosting forms
- **Provider Integration**: Automatic URL population when selecting providers
- **Provider Status Management**: Active/Inactive status tracking
- **Provider Search**: Search providers by name, URL, or description

### Dashboard & Analytics
- **Comprehensive Dashboard**: Overview of all hosting and domain statistics
- **Expiry Alerts**: Visual indicators for expiring services
- **Activity Logging**: Complete audit trail of all actions
- **Real-time Statistics**: Live updates of hosting and domain counts
- **Quick Actions**: Easy access to add new hosting or domains

### Security Features
- **Encrypted Credentials**: All sensitive data is encrypted at rest
- **Access Control**: Role-based access to hosting and domain information
- **Audit Trail**: Complete logging of all actions and changes
- **Company Isolation**: Multi-tenant support with company-specific data

## Installation

1. **Module Installation**:
   ```bash
   # The module should be placed in the Modules/ServerManager directory
   # Run the activation command
   php artisan servermanager:activate
   ```

2. **Database Migration**:
   ```bash
   # Run module migrations
   php artisan module:migrate ServerManager
   ```

3. **Module Activation**:
   - Go to Admin Panel > Custom Modules
   - Find "ServerManager" and activate it
   - The module will be available in the main navigation

## Database Structure

### Server Hostings Table
- Complete hosting service information
- Credential management (encrypted)
- SSL certificate tracking
- Backup schedule management
- Cost and billing information

### Server Domains Table
- Domain registration details
- Registrar information
- DNS and nameserver records
- Expiry and renewal tracking
- Hosting service linking

### Server Logs Table
- Complete activity logging
- Change tracking with before/after values
- User action attribution
- IP address and user agent logging

### Server Settings Table
- Module-specific configuration
- Company-level settings
- Customizable notification preferences

## Usage

### Adding a New Hosting Service
1. Navigate to Server Manager > Hosting
2. Click "Add New Hosting"
3. Fill in the required information:
   - Hosting name and domain
   - Provider and server type
   - Purchase and renewal dates
   - Access credentials (optional)
   - SSL certificate details (optional)
4. Save the hosting service

### Adding a New Domain
1. Navigate to Server Manager > Domain
2. Click "Add New Domain"
3. Fill in the required information:
   - Domain name and provider
   - Registration and expiry dates
   - Associated hosting (optional)
   - DNS information (optional)
4. Save the domain

### Dashboard Overview
- View total hosting and domain counts
- Monitor expiring services
- Track recent activities
- Quick access to add new services

## Configuration

The module includes several configuration options:

### Hosting Settings
- Default status for new hostings
- Auto-renewal reminder days
- SSL expiry reminder days
- Backup reminder frequency

### Domain Settings
- Default status for new domains
- Expiry reminder days
- Auto-renewal reminder days
- DNS check intervals

### Notification Settings
- Email notifications
- SMS notifications (if available)
- In-app notifications

## API Endpoints

The module provides RESTful API endpoints for integration:

### Hosting Endpoints
- `GET /api/server-manager/hosting` - List all hostings
- `POST /api/server-manager/hosting` - Create new hosting
- `GET /api/server-manager/hosting/{id}` - Get hosting details
- `PUT /api/server-manager/hosting/{id}` - Update hosting
- `DELETE /api/server-manager/hosting/{id}` - Delete hosting

### Domain Endpoints
- `GET /api/server-manager/domain` - List all domains
- `POST /api/server-manager/domain` - Create new domain
- `GET /api/server-manager/domain/{id}` - Get domain details
- `PUT /api/server-manager/domain/{id}` - Update domain
- `DELETE /api/server-manager/domain/{id}` - Delete domain

### Statistics Endpoints
- `GET /api/server-manager/statistics` - Get dashboard statistics
- `GET /api/server-manager/activities` - Get recent activities

## Security Considerations

- All sensitive credentials are encrypted using Laravel's encryption
- Access is controlled through Worksuite's existing permission system
- All actions are logged for audit purposes
- Company isolation ensures data privacy

## Support

For support and questions:
- Email: support@worksuite.com
- Documentation: Available in the module directory
- Issues: Report through the Worksuite support system

## License

This module is licensed under the MIT License and is part of the Worksuite CRM ecosystem.

## Version History

- **v1.0.0**: Initial release with hosting and domain management
- Comprehensive dashboard and analytics
- Secure credential management
- Complete audit logging
- Multi-tenant support 