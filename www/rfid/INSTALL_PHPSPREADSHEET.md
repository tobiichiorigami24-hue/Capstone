# How to Install PhpSpreadsheet (Manual Method)

Since Composer is not installed, you can manually download and install PhpSpreadsheet:

## Method 1: Download via Browser (Easiest)

1. **Download PhpSpreadsheet:**
   - Go to: https://github.com/PHPOffice/PhpSpreadsheet/releases
   - Download the latest release ZIP file (e.g., `master.zip` or latest version)

2. **Extract the files:**
   - Extract the ZIP file
   - Copy the `src` folder from the extracted archive

3. **Place in your project:**
   - Create a folder: `vendor/phpoffice/phpspreadsheet/src/`
   - Copy all files from the extracted `src` folder to `vendor/phpoffice/phpspreadsheet/src/`

4. **Create autoload file:**
   - Create `vendor/autoload.php` in your project root with this content:

```php
<?php
// Simple autoloader for PhpSpreadsheet
spl_autoload_register(function ($class) {
    // PhpSpreadsheet namespace
    if (strpos($class, 'PhpOffice\\PhpSpreadsheet\\') === 0) {
        $class = str_replace('PhpOffice\\PhpSpreadsheet\\', '', $class);
        $class = str_replace('\\', '/', $class);
        $file = __DIR__ . '/phpoffice/phpspreadsheet/src/' . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
        }
    }
});
```

## Method 2: Install Composer (Recommended)

If you want to use Composer (easier to manage):

1. **Download Composer:**
   - Go to: https://getcomposer.org/download/
   - Download `Composer-Setup.exe` for Windows
   - Install it

2. **After installation, run:**
   ```bash
   cd d:\RFIDHFA\UniServerZ\www\rfid
   composer install
   ```

## Method 3: Use pre-built package

1. Download a pre-built vendor folder with PhpSpreadsheet already included
2. Extract it to your project root

## Quick Manual Setup

If you just want to get it working quickly:

1. Download: https://github.com/PHPOffice/PhpSpreadsheet/archive/refs/heads/master.zip
2. Extract the ZIP
3. Copy the entire `src` folder to: `vendor/phpoffice/phpspreadsheet/src/`
4. Create `vendor/autoload.php` with the autoloader code above

Then refresh the Archive Logs page and try exporting again!

