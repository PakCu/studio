#!/bin/bash

# Studio Booking System - Installation Script
# Run this script to setup the project quickly

echo "=================================="
echo "Studio Booking System - Installer"
echo "=================================="
echo ""

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Check if running with proper permissions
if [ "$EUID" -ne 0 ]; then 
    echo -e "${YELLOW}Note: You might need sudo for some operations${NC}"
fi

# Step 1: Create folder structure
echo -e "${GREEN}[1/7] Creating folder structure...${NC}"
mkdir -p studio-booking/admin
cd studio-booking
echo "✓ Folders created"
echo ""

# Step 2: Check requirements
echo -e "${GREEN}[2/7] Checking requirements...${NC}"

# Check PHP
if command -v php &> /dev/null; then
    PHP_VERSION=$(php -v | head -n 1 | cut -d " " -f 2 | cut -d "." -f 1,2)
    echo "✓ PHP $PHP_VERSION found"
else
    echo -e "${RED}✗ PHP not found. Please install PHP 7.4 or higher${NC}"
    exit 1
fi

# Check MySQL
if command -v mysql &> /dev/null; then
    MYSQL_VERSION=$(mysql --version | awk '{print $3}')
    echo "✓ MySQL $MYSQL_VERSION found"
else
    echo -e "${RED}✗ MySQL not found. Please install MySQL 5.7 or higher${NC}"
    exit 1
fi

echo ""

# Step 3: Database setup
echo -e "${GREEN}[3/7] Setting up database...${NC}"
read -p "Enter MySQL username [root]: " DB_USER
DB_USER=${DB_USER:-root}

read -sp "Enter MySQL password: " DB_PASS
echo ""

read -p "Enter database name [studio_booking]: " DB_NAME
DB_NAME=${DB_NAME:-studio_booking}

# Create database
echo "Creating database..."
mysql -u "$DB_USER" -p"$DB_PASS" -e "CREATE DATABASE IF NOT EXISTS $DB_NAME;" 2>/dev/null

if [ $? -eq 0 ]; then
    echo "✓ Database created successfully"
else
    echo -e "${RED}✗ Failed to create database. Check your credentials${NC}"
    exit 1
fi

echo ""

# Step 4: Download files reminder
echo -e "${GREEN}[4/7] File download instructions${NC}"
echo "Please download the following files from the artifacts:"
echo ""
echo "Root files:"
echo "  - index.php"
echo "  - payment.php"
echo "  - callback.php"
echo "  - success.php"
echo "  - database_schema_with_admin.sql"
echo ""
echo "Admin files (in admin/ folder):"
echo "  - login.php"
echo "  - logout.php"
echo "  - dashboard.php"
echo "  - bookings.php"
echo "  - edit_booking.php"
echo "  - studios.php"
echo "  - reports.php"
echo ""
read -p "Press ENTER when files are ready..."

# Step 5: Import database
echo ""
echo -e "${GREEN}[5/7] Importing database...${NC}"
if [ -f "database_schema_with_admin.sql" ]; then
    mysql -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" < database_schema_with_admin.sql
    if [ $? -eq 0 ]; then
        echo "✓ Database imported successfully"
    else
        echo -e "${RED}✗ Failed to import database${NC}"
        exit 1
    fi
else
    echo -e "${YELLOW}⚠ database_schema_with_admin.sql not found${NC}"
    echo "Please import manually: mysql -u $DB_USER -p $DB_NAME < database_schema_with_admin.sql"
fi

echo ""

# Step 6: Configure database connection
echo -e "${GREEN}[6/7] Configuring database connection...${NC}"
echo "Updating database credentials in PHP files..."

# Function to update DB config in files
update_db_config() {
    local file=$1
    if [ -f "$file" ]; then
        # This is a placeholder - you'll need to manually update the files
        echo "  - $file (update manually)"
    fi
}

# List files to update
update_db_config "index.php"
update_db_config "payment.php"
update_db_config "callback.php"
update_db_config "success.php"
update_db_config "admin/login.php"
update_db_config "admin/dashboard.php"
update_db_config "admin/bookings.php"
update_db_config "admin/edit_booking.php"
update_db_config "admin/studios.php"
update_db_config "admin/reports.php"

echo ""
echo "Update these values in all PHP files:"
echo "\$host = 'localhost';"
echo "\$dbname = '$DB_NAME';"
echo "\$username = '$DB_USER';"
echo "\$password = 'YOUR_PASSWORD';"
echo ""

# Step 7: Billplz configuration
echo -e "${GREEN}[7/7] Billplz configuration${NC}"
echo ""
echo "To configure Billplz, update these files:"
echo ""
echo "payment.php:"
echo "  \$billplz_api_key = 'YOUR_BILLPLZ_API_KEY';"
echo "  \$billplz_collection_id = 'YOUR_COLLECTION_ID';"
echo "  \$billplz_is_sandbox = true; // false for production"
echo ""
echo "callback.php:"
echo "  \$billplz_x_signature = 'YOUR_X_SIGNATURE_KEY';"
echo ""

# Set permissions
echo -e "${GREEN}Setting file permissions...${NC}"
chmod -R 755 .
echo "✓ Permissions set"
echo ""

# Final instructions
echo "=================================="
echo -e "${GREEN}Installation Complete!${NC}"
echo "=================================="
echo ""
echo "Next steps:"
echo ""
echo "1. Update database credentials in all PHP files"
echo "2. Configure Billplz API keys"
echo "3. Access your system:"
echo ""
echo "   User Site:  http://localhost/studio-booking/index.php"
echo "   Admin Panel: http://localhost/studio-booking/admin/login.php"
echo ""
echo "   Admin Login:"
echo "   Username: admin"
echo "   Password: admin123"
echo ""
echo -e "${YELLOW}⚠ IMPORTANT: Change admin password for production!${NC}"
echo ""
echo "For detailed instructions, check README.md"
echo ""
echo "Happy coding! 🚀"