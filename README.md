# Server Manager Module

A comprehensive server management module for Worksuite CRM that combines hosting and domain management functionality in a single, powerful module.

## Features

### Hosting Management
- **Complete Hosting Tracking**: Manage all your hosting services in one place
- **Provider Management**: Track hosting providers, server types, and configurations
- **Access Credentials**: Securely store and manage FTP, database, and control panel credentials
- **SSL Certificate Tracking**: Monitor SSL certificate expiry dates
- **Backup Management**: Track backup schedules and last backup dates
- **Cost Management**: Monitor monthly and annual hosting costs
- **Renewal Tracking**: Get alerts for upcoming hosting renewals

### Domain Management
- **Domain Registration Tracking**: Monitor domain registration and expiry dates
- **Registrar Management**: Track domain registrars and provider information
- **DNS Management**: Store and manage DNS records and nameservers
- **WHOIS Protection**: Track WHOIS protection status
- **Auto-renewal Settings**: Manage domain auto-renewal preferences
- **Domain-Hosting Linking**: Link domains to their associated hosting services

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