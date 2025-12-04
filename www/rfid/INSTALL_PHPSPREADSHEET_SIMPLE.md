# Simple Installation Guide para sa PhpSpreadsheet

## Step 1: Download PhpSpreadsheet

1. Buksan ang browser
2. Pumunta sa: https://github.com/PHPOffice/PhpSpreadsheet/archive/refs/heads/master.zip
3. I-download ang ZIP file

## Step 2: Extract at ilagay sa tamang lugar

1. I-extract ang downloaded ZIP file
2. Hanapin ang folder na `PhpSpreadsheet-master/src`
3. Kopyahin ang buong `src` folder
4. Ilagay sa: `d:\RFIDHFA\UniServerZ\www\rfid\vendor\phpoffice\phpspreadsheet\`
5. Dapat ang structure ay:
   ```
   vendor/
     phpoffice/
       phpspreadsheet/
         src/
           PhpSpreadsheet/
           (all other folders and files)
   ```

## Step 3: Verify

Pagkatapos ng installation, i-refresh ang Archive Logs page. Dapat hindi na lumabas ang error.

## Alternative: Gamitin ang CSV (Temporary)

Kung hindi pa makakapag-download ng PhpSpreadsheet ngayon, pwede mo gamitin ang CSV export temporarily. Pero mas recommended ang Excel format dahil mas organized.

---

**Note:** Ang `vendor/autoload.php` file ay nandun na sa project. Kailangan mo lang i-download at ilagay ang PhpSpreadsheet files sa tamang folder.

