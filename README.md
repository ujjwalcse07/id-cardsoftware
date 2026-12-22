# ID Card Management System (Web + Native Java Android App)

## 1. Web Application Setup (InfinityFree / Localhost)
1. **Database**:
   - Open **phpMyAdmin** on InfinityFree (or local XAMPP).
   - Create a database and import `web/database.sql`.
2. **Configuration**:
   - Edit `web/config/db.php` and set your `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS`.
3. **Upload**:
   - Upload everything inside `web/` to your `htdocs/` folder on InfinityFree.
   - Ensure `web/uploads/photos/` has write permissions (`755`).
4. **Default Logins**:
   - **Admin**: `admin` / `admin123`
   - **Operator**: `operator1` / `operator123`

## 2. Native Java Android App Setup
1. Open the `android/` folder in **Android Studio**.
2. Open `android/app/src/main/java/com/idcard/app/ApiClient.java` and update `BASE_URL` to your live domain:
   ```java
   public static final String BASE_URL = "https://yourdomain.com/api/";
   ```
3. Sync Gradle and build the APK (`Build > Build Bundle(s) / APK(s) > Build APK(s)`).
