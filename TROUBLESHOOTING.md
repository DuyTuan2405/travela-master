# 🔧 TROUBLESHOOTING - GỠI BỎ LỖI

## ⚠️ LỖI PHỔ BIẾN VÀ GIẢI PHÁP

### 1. "npm ERR! Cannot find module @capacitor/core"
**Nguyên nhân**: Dependencies chưa được cài đặt
**Giải pháp**:
```bash
npm install
npm install @capacitor/core @capacitor/cli @capacitor/android
```

### 2. "java: command not found" hoặc "JAVA_HOME not set"
**Nguyên nhân**: Java chưa được cài hoặc biến môi trường không được thiết lập
**Giải pháp**:
1. Cài Java JDK 11+ từ https://adoptium.net/
2. Thiết lập `JAVA_HOME` environment variable:
   - **Windows PowerShell (Admin)**:
     ```powershell
     [Environment]::SetEnvironmentVariable('JAVA_HOME', 'C:\Program Files\Java\jdk-11', 'User')
     ```
   - **Hoặc qua Settings**:
     - Control Panel → System → Advanced System Settings
     - Environment Variables → New
     - Variable name: `JAVA_HOME`
     - Variable value: `C:\Program Files\Java\jdk-11`
3. Khởi động lại terminal

### 3. "error: no devices/emulators found"
**Nguyên nhân**: Android emulator chưa chạy
**Giải pháp**:
```bash
# Liệt kê các AVD có sẵn
emulator -list-avds

# Khởi động emulator (thay tên của bạn)
emulator -avd Pixel_5_API_33

# Đợi cho đến khi hình nền emulator xuất hiện (~2 phút lần đầu)

# Kiểm tra lại
adb devices
```

### 4. "Unable to locate gradle wrapper"
**Nguyên nhân**: Gradle wrapper chưa được tạo
**Giải pháp**:
```bash
cd android
# Windows
gradlew.bat assembleDebug

# Linux/Mac
chmod +x gradlew
./gradlew assembleDebug
```

### 5. "APK install failed - package name exists"
**Nguyên nhân**: Phiên bản cũ của app đã được cài
**Giải pháp**:
```bash
# Xóa app cũ
adb uninstall com.travela.app

# Xóa data/cache
adb shell pm clear com.travela.app

# Cài lại
adb install -r android/app/build/outputs/apk/debug/app-debug.apk
```

### 6. "App won't load - blank screen or spinner"
**Nguyên nhân**: Có thể vì:
- Laravel server không chạy
- Network không được kết nối
- URL backend sai

**Giải pháp**:
1. **Kiểm tra Laravel server**:
   ```bash
   php artisan serve
   # Output phải là: http://localhost:8000
   ```

2. **Kiểm tra network trong emulator**:
   - Settings → Network & Internet
   - Đảm bảo WiFi hoặc Mobile data bật

3. **Kiểm tra URL**:
   - Mở file `capacitor.config.ts`
   - Đảm bảo URL là `http://10.0.2.2:8000` (cho emulator)
   - Sau đó chạy: `npm run cap:android`

4. **Xem console log**:
   ```bash
   adb logcat | grep "Capacitor\|Travela\|ERR"
   ```

### 7. "Build failed: Gradle sync failed"
**Nguyên nhân**: Android SDK hoặc Gradle configuration issue
**Giải pháp**:
```bash
cd android

# Clean cache
./gradlew clean

# Rebuild
./gradlew build

# Hoặc dùng gradlew.bat trên Windows
gradlew.bat clean
gradlew.bat build
```

### 8. "ANDROID_SDK_ROOT not set"
**Nguyên nhân**: Biến môi trường không được thiết lập
**Giải pháp**:
```powershell
# Windows PowerShell (Admin)
[Environment]::SetEnvironmentVariable('ANDROID_SDK_ROOT', 'C:\Users\[username]\AppData\Local\Android\Sdk', 'User')
[Environment]::SetEnvironmentVariable('ANDROID_HOME', 'C:\Users\[username]\AppData\Local\Android\Sdk', 'User')

# Khởi động lại terminal
```

### 9. "Capacitor sync failed - public directory not found"
**Nguyên nhân**: File index.html hoặc public folder bị xóa
**Giải pháp**:
```bash
# Khôi phục file public/index.html
# Hoặc chạy: npm run build

# Sau đó sync lại
npx cap sync android
```

### 10. "Chrome DevTools not working / Cannot debug"
**Nguyên nhân**: Cấu hình debug chưa được enable
**Giải pháp**:
```bash
# Xem console trực tiếp
adb logcat

# Hoặc dùng Android Studio Device Monitor
# Tools → Android Device Monitor
```

---

## 🔍 DEBUGGING TIPS

### 1. **Xem Console Log từ App**
```bash
adb logcat -s "Travela\|Capacitor\|chromium"
```

### 2. **Xem Network Requests**
- Mở Chrome
- Truy cập: `chrome://inspect`
- Chọn emulator
- Click "Inspect"

### 3. **Xoá Cache & Data**
```bash
adb shell pm clear com.travela.app

# Hoặc từ emulator:
# Settings → Apps → Travela → Clear Cache/Data
```

### 4. **Buộc Reload App**
```bash
# Trong emulator, bấm: Ctrl + R
# Hoặc: Cmd + R (nếu PhantomJS)
```

### 5. **Kiểm tra File Assets**
```bash
adb shell
cd /data/data/com.travela.app/files
ls -la
```

---

## 📋 CHECKLIST TRƯỚC KHI BUILD

- [ ] Java JDK 11+ cài đặt: `java -version`
- [ ] Android SDK Platform 33+ cài đặt
- [ ] JAVA_HOME biến môi trường được thiết lập
- [ ] ANDROID_SDK_ROOT được thiết lập
- [ ] Node.js + npm cài đặt: `npm --version`
- [ ] Laravel dependencies cài đặt: `composer install && npm install`
- [ ] `.env` file được tạo: `cp .env.example .env`
- [ ] Application key được tạo: `php artisan key:generate`

---

## 🆘 VẤN ĐỀ KHÁC

Nếu vấn đề của bạn không nằm trong danh sách trên:

1. **Xem đầu ra lỗi đầy đủ**:
   ```bash
   npm run cap:android 2>&1 | tee build.log
   cat build.log
   ```

2. **Kiểm tra tài liệu**:
   - https://capacitorjs.com/docs/getting-started
   - https://developer.android.com/training/basics/firstapp

3. **Xóa và rebuild từ đầu**:
   ```bash
   # Xóa Android project
   rm -r android

   # Thêm lại
   npx cap add android

   # Sync
   npx cap sync android

   # Build
   cd android && ./gradlew assembleDebug
   ```

---

## 💡 TIPS HỮUÍCH

1. **Tăng tốc độ emulator**: Bật `GPU Acceleration` trong Android Studio
2. **Giảm dung lượng APK**: Dùng `Android Profiler` để xem assets nào quá lớn
3. **Test trên nhiều devices**: Tạo AVD khác nhau với API level khác nhau
4. **Backup keystore**: Nếu build release, lưu giữ file `.keystore` an toàn

---

**Vẫn cần giúp?** Kiểm tra lại `MOBILE_SETUP.md` hoặc tham khảo tài liệu chính thức từ Capacitor & Android Developer
