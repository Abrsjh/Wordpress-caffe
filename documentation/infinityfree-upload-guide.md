# InfinityFree Upload Guide for Coastal Kitchen Bistro WordPress Project

This guide provides detailed instructions for uploading the Coastal Kitchen Bistro WordPress project to InfinityFree hosting.

## 1. Prepare Your Files

Before uploading to InfinityFree, you need to prepare your files properly:

### A. Creating a Theme ZIP File

1. Navigate to your project folder
2. Locate the `wp-content/themes/coastal-kitchen-theme` directory
3. Create a ZIP file of the entire theme folder:
   - Right-click on the `coastal-kitchen-theme` folder
   - Select "Compress" or "Send to > Compressed (zipped) folder"
   - Name it `coastal-kitchen-theme.zip`
   - This ZIP file will be used for theme installation in WordPress

## 2. Set Up InfinityFree Account

1. Go to [InfinityFree.net](https://infinityfree.net/)
2. Click "Sign up" and create a free account with your email
3. Verify your email address
4. Log in to your InfinityFree account dashboard

## 3. Create Your Free Hosting Account

1. In your InfinityFree dashboard, click "New Account" under "Free Hosting"
2. Choose a subdomain (e.g., coastalkitchen.infinityfreeapp.com) or connect your own domain
3. Complete the account creation form
4. Wait for activation (usually immediate)

## 4. Access Your Control Panel

1. In your InfinityFree dashboard, click "Control Panel" for your new hosting account
2. This will take you to the cPanel-like interface (VistaPanel)

## 5. Create a Database

1. In VistaPanel, find "MySQL Databases" in the "Databases" section
2. Create a new database:
   - Database name prefix is predetermined
   - Add a suffix (e.g., `wordpress`)
   - The full database name will be something like `epiz_12345678_wordpress`
3. Create a database user:
   - Username prefix is predetermined
   - Add a suffix (e.g., `wpuser`)
   - Create a strong password
4. Assign the user to the database with all privileges
5. **Important:** Write down the full database name, username, and password

## 6. Install WordPress (Option A: Auto-Installer)

1. In VistaPanel, find "Softaculous Apps Installer" in the "Software" section
2. Click on WordPress or search for it
3. Click "Install Now"
4. Configure the installation:
   - Choose protocol (https://)
   - Select your domain
   - Leave directory blank for root installation (or enter a subdirectory like "restaurant" if preferred)
   - Site name: "Coastal Kitchen Bistro"
   - Site description: "Modern American restaurant with seafood specialties"
   - Create admin credentials (username, password, email)
   - Select language (English)
   - Connect to your database (select the database you created)
5. Click "Install" to complete WordPress installation
6. Note the admin URL provided (typically yourdomain.com/wp-admin)

## 7. Install WordPress (Option B: Manual Upload)

If you prefer manual installation or the auto-installer isn't available:

1. Download the latest WordPress from [WordPress.org](https://wordpress.org/download/)
2. Extract the WordPress files on your local computer
3. Create a `wp-config.php` file:
   - Rename `wp-config-sample.php` to `wp-config.php`
   - Edit the file to add your database details:
     ```php
     define('DB_NAME', 'your_database_name');
     define('DB_USER', 'your_database_username');
     define('DB_PASSWORD', 'your_database_password');
     define('DB_HOST', 'your_database_host'); // Usually "localhost" or "sql.infinityfree.com"
     ```
   - Generate and add authentication keys from [https://api.wordpress.org/secret-key/1.1/salt/](https://api.wordpress.org/secret-key/1.1/salt/)

4. Upload WordPress files (see FTP instructions in step 8)
5. Run the installation by visiting your domain in a browser

## 8. Access Your Site via FTP

1. In VistaPanel, go to "FTP Accounts" in the "Files" section
2. Note your FTP credentials:
   - Host: Your FTP hostname (usually ftpupload.net or provided in the panel)
   - Username: Your full FTP username (e.g., epiz_12345678)
   - Password: Your FTP password
   - Port: 21

3. Download and install a free FTP client:
   - [FileZilla](https://filezilla-project.org/) (Windows, Mac, Linux)
   - [WinSCP](https://winscp.net/) (Windows only)
   - [Cyberduck](https://cyberduck.io/) (Mac, Windows)

4. Connect to your FTP server:
   - Open your FTP client
   - Enter the host, username, password, and port
   - Click "Connect" or "Login"

## 9. Upload Your Theme via FTP

After connecting via FTP:

1. Navigate to the WordPress themes directory on the server:
   - If WordPress is installed in the root: `/htdocs/wp-content/themes/`
   - If WordPress is in a subdirectory: `/htdocs/[subdirectory]/wp-content/themes/`

2. Upload the `coastal-kitchen-theme` folder:
   - Drag and drop the folder from your computer to the themes directory
   - Or use the upload feature in your FTP client
   - **Make sure you upload the folder itself, not just its contents**

3. Verify the upload:
   - Check that all files and subdirectories are properly uploaded
   - The path should look like `/htdocs/wp-content/themes/coastal-kitchen-theme/`

## 10. Upload Your Theme via WordPress Admin

Alternatively, you can upload your theme via the WordPress admin panel:

1. Log in to your WordPress admin panel (yourdomain.com/wp-admin)
2. Go to Appearance → Themes → Add New → Upload Theme
3. Click "Choose File" and select your `coastal-kitchen-theme.zip` file
4. Click "Install Now"
5. After installation, click "Activate" to activate the theme

## 11. Install Required Plugins

1. In WordPress admin, go to Plugins → Add New
2. Search for and install each of these plugins:
   - Advanced Custom Fields (for custom fields)
   - Setmore Appointments (for booking integration)
   - Yoast SEO or Rank Math (for SEO features)
3. Activate all installed plugins
4. Configure each plugin according to documentation

## 12. Import or Create Content

### Option A: Manual Content Creation

1. Create pages for each main section:
   - Go to Pages → Add New
   - Create pages for: Home, About, Menu, Reservations, Contact
   - Copy content from your sample HTML files into each page
   - Format as needed using the WordPress editor

2. Set up custom post types:
   - Create menu items (Menu Items → Add New)
   - Add staff profiles (Staff → Add New)
   - Create events (Events → Add New)
   - Add testimonials (Testimonials → Add New)

### Option B: Import Content (Advanced)

If you have experience creating WordPress export files:

1. Convert your sample content to a WordPress WXR (XML) file
2. Go to Tools → Import → WordPress
3. Upload and import your WXR file

## 13. Configure Theme Settings

1. Go to Appearance → Customize
2. Configure all theme settings:
   - Site Identity (logo, title, tagline)
   - Colors and typography
   - Header and footer options
   - Homepage sections
   - Menu settings
   - Widget areas

## 14. Set Up Navigation

1. Go to Appearance → Menus
2. Create a new menu called "Main Menu"
3. Add all your important pages to the menu
4. Set the menu location to "Primary Menu"
5. Create additional menus as needed (footer menu, etc.)

## 15. Set Your Homepage

1. Go to Settings → Reading
2. Select "A static page" for "Your homepage displays"
3. Choose your Home page from the dropdown
4. Select your blog page (if applicable)
5. Save changes

## 16. Connect Setmore Booking

1. Log in to your Setmore account (or create one)
2. Configure the Setmore plugin in WordPress
3. Add your Setmore booking button to the Reservations page
4. Test the booking functionality

## 17. Final Checks and Optimization

1. Test your website on various devices and browsers
2. Check all links and functionality
3. Verify SEO elements are properly implemented
4. Test site performance and make optimizations if needed
5. Test the reservation system

## Troubleshooting Common Issues

### FTP Connection Problems

- Verify your FTP credentials are correct
- Try passive mode if you have connection issues
- Some networks block FTP; try using a different network

### Database Connection Errors

- Double-check your database credentials
- Make sure the database user has correct permissions
- Verify the database host is correct

### Theme Not Appearing

- Check that you uploaded to the correct themes directory
- Verify file permissions (directories: 755, files: 644)
- Make sure all theme files are uploaded completely

### Plugin Installation Failures

- Check PHP memory limit (may need to contact InfinityFree support)
- Try uploading plugins via FTP instead
- Some plugins may not be compatible with InfinityFree's environment

### Slow Performance

- Optimize your images further
- Consider a caching plugin like WP Super Cache
- Minimize the use of large plugins

## Additional Resources

- [InfinityFree Knowledge Base](https://support.infinityfree.net/)
- [WordPress Documentation](https://wordpress.org/support/)
- [FileZilla Documentation](https://wiki.filezilla-project.org/Documentation)

---

For more detailed information about this WordPress project, refer to the other documentation files in this repository.