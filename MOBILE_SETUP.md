# Hướng Dẫn Chuyển Travela Web Sang Mobile App (Android)

## 📱 Tổng Quan
Ứng dụng Travela đã được cấu hình để chạy trên Android thông qua **Capacitor** - một framework giúp wrap ứng dụng web thành native mobile app.

## ✅ Yêu Cầu Hệ Thống

Trước khi bắt đầu, bạn cần cài đặt:

### 1. **Node.js và npm**
   - Tải từ: https://nodejs.org/ (khuyến nghị LTS version)
   - Kiểm tra: `node --version` và `npm --version`

### 2. **Java Development Kit (JDK)**
   - Tải JDK 11 hoặc cao hơn từ: https://www.oracle.com/java/technologies/javase-downloads.html
   - Hoặc tải OpenJDK từ: https://adoptium.net/
   - Kiểm tra: `java -version`
   - **Thiết lập biến môi trường JAVA_HOME** (quan trọng!)

### 3. **Android Studio**
   - Tải từ: https://developer.android.com/studio
   - Sau khi cài đặt, mở Android Studio và cài đặt Android SDK:
     - SDK Platform Android 13 (API level 33+)
     - Android SDK Platform-Tools
     - Android Emulator

### 4. **Android SDK**
   - Mở Android Studio → Tools → SDK Manager
   - Cài đặt:
     - Android SDK Platform 33+
     - Android SDK Platform-Tools
     - Android Emulator
   - Lưu lại đường dẫn SDK (thường là `C:\Users\[username]\AppData\Local\Android\Sdk`)

### 5. **Thiết lập Biến Môi Trường**
Thêm các biến môi trường trên Windows:

```
JAVA_HOME = C:\Program Files\Java\jdk-11
ANDROID_SDK_ROOT = C:\Users\[username]\AppData\Local\Android\Sdk
ANDROID_HOME = C:\Users\[username]\AppData\Local\Android\Sdk
```

Hoặc chạy lệnh PowerShell (với quyền Admin):
```powershell
[Environment]::SetEnvironmentVariable('JAVA_HOME', 'C:\Program Files\Java\jdk-11', 'User')
[Environment]::SetEnvironmentVariable('ANDROID_SDK_ROOT', 'C:\Users\[username]\AppData\Local\Android\Sdk', 'User')
[Environment]::SetEnvironmentVariable('ANDROID_HOME', 'C:\Users\[username]\AppData\Local\Android\Sdk', 'User')
```

Sau đó mở lại PowerShell để áp dụng thay đổi.

## 🚀 Bước 1: Chuẩn Bị Ứng Dụng Laravel

### 1.1 Đảm bảo ứng dụng chạy bình thường
```bash
# Nếu chưa cài dependencies
composer install
npm install

# Tạo .env nếu chưa có
cp .env.example .env

# Tạo Application Key
php artisan key:generate

# Migrate database nếu cần
php artisan migrate --seed
```

### 1.2 Khởi động Laravel development server
```bash
# Terminal 1: Khởi động Laravel server
php artisan serve

# Server sẽ chạy trên http://localhost:8000
```

**Lưu ý quan trọng**: Máy ảo Android Studio sẽ truy cập Laravel server qua `http://10.0.2.2:8000` (địa chỉ đặc biệt cho localhost trong emulator Android)

## 🔧 Bước 2: Build Ứng Dụng Mobile

### 2.1 Sync Capacitor
```bash
# Terminal 2: Chạy trong thư mục project
npm run cap:android
```

Lệnh này sẽ:
- Build ứng dụng web
- Đồng bộ web assets với Android project

### 2.2 Build APK cho Emulator (Debuggable)
```bash
# Tạo gradlew wrapper nếu chưa có
cd android
chmod +x gradlew  # Trên Linux/Mac
# Hoặc bỏ qua nếu trên Windows, gradlew.bat sẽ được sử dụng tự động

# Build APK Debug (cho emulator)
./gradlew assembleDebug

# File APK sẽ nằm tại:
# android/app/build/outputs/apk/debug/app-debug.apk
```

### 2.3 Build APK cho Production (Release)
```bash
cd android

# Tạo keystore (chỉ làm lần đầu)
keytool -genkey -v -keystore travela-release-key.keystore -keyalg RSA -keysize 2048 -validity 10000 -alias travela-key

# Build APK Release
./gradlew assembleRelease

# File APK sẽ nằm tại:
# android/app/build/outputs/apk/release/app-release.apk
```

## 📱 Bước 3: Chạy Trên Android Emulator

### 3.1 Tạo Android Virtual Device (AVD) - Máy Ảo
1. Mở **Android Studio**
2. Vào **Tools → Device Manager**
3. Click **Create Device**
4. Chọn:
   - **Device**: Pixel 5 (hoặc device yêu thích)
   - **System Image**: API 33 (Android 13) - preferably arm64-v8a nếu máy tính là x86_64
5. Click **Finish**

### 3.2 Khởi động Emulator
```bash
# Tìm danh sách AVD
emulator -list-avds

# Khởi động emulator (thay tên AVD)
emulator -avd Pixel_5_API_33

# Hoặc dùng AVD Manager trong Android Studio
```

**Chờ emulator khởi động hoàn toàn** (sẽ mất 1-2 phút lần đầu)

### 3.3 Cài đặt APK lên Emulator
```bash
# Kiểm tra emulator đã sẵn sàng
adb devices

# Output sẽ hiển thị emulator nếu khởi động thành công

# Cài APK Debug
adb install -r android/app/build/outputs/apk/debug/app-debug.apk

# Hoặc mở Android Studio's Device Manager và kéo file APK vào
```

### 3.4 Chạy Ứng Dụng
- Click biểu tượng "Travela" trên emulator
- Ứng dụng sẽ tự động kết nối đến `http://10.0.2.2:8000`
- **Laravel server phải đang chạy** (xem Bước 1.2)

## 📦 Bước 4: Tải APK File Để Cài Đặt

### Tải APK từ Emulator
```bash
# Debug APK
cd app/build/outputs/apk/debug
# Sao chép file app-debug.apk

# Release APK
cd android/app/build/outputs/apk/release/
# Sao chép file app-release.apk
```

### Cài Đặt APK Trên Điện Thoại Android Thực Tế
1. Chuyển file APK sang điện thoại
2. Mở file manager trên điện thoại
3. Tìm và click file APK
4. Click **Cài đặt**

**Lưu ý**: Để cài APK release trên điện thoại thực tế, bạn cần đảm bảo:
- Ứng dụng được signed với keystore
- URL backend được cấu hình đúng (không phải `10.0.2.2` mà là domain thực tế hoặc IP máy chủ)

## 🔗 Cấu Hình Backend cho Production

Khi triển khai trên điện thoại thực tế, bạn cần cập nhật URL server:

### Cập nhật capacitor.config.ts
```typescript
// Cho production
const isProd = true;
const serverUrl = isProd 
  ? 'https://api.travela.com' // Thay bằng domain thực tế
  : 'http://10.0.2.2:8000';   // Cho emulator

const config: CapacitorConfig = {
  // ...
  server: {
    url: serverUrl,
    androidScheme: 'https',
  },
};
```

Sau đó sync lại:
```bash
npm run cap:android
```

## 🐛 Troubleshooting

### Emulator không khởi động
```bash
# Xóa cache dan khởi động lại
emulator -avd Pixel_5_API_33 -wipe-data

# Hoặc tăng RAM cho emulator
# Mở: ~/.android/avd/[device-name]/config.ini
# Đặt: hw.ram.size = 4096
```

### APK không cài được
```bash
# Xóa APK cũ
adb uninstall com.travela.app

# Cài lại
adb install -r android/app/build/outputs/apk/debug/app-debug.apk
```

### Ứng dụng không tải
1. Kiểm tra **Laravel server có chạy không**: `php artisan serve`
2. Kiểm tra **console emulator** để xem lỗi
3. Kiểm tra **network trong emulator** (Settings → Network & Internet)

### Lỗi "Unable to access com.travela.app"
- Xóa app: `adb uninstall com.travela.app`
- Xóa cache: `adb shell pm clear com.travela.app`
- Cài lại APK

## 📝 Script Tất-Cả-Trong-Một (Quick Start)

Tạo file `mobile-build.bat` trong thư mục project (Windows):

```batch
@echo off
REM Kiểm tra yêu cầu hệ thống
echo Checking requirements...
where npm >nul 2>nul || (echo npm not found! && exit /b 1)
where java >nul 2>nul || (echo Java not found! && exit /b 1)

REM Build app
echo Building Android app...
npm run cap:android

REM Build APK
echo Building APK...
cd android
call gradlew.bat assembleDebug
cd ..

echo Build complete! APK at: android/app/build/outputs/apk/debug/app-debug.apk
echo Starting emulator and installing app...

REM Cài APK
adb install -r android/app/build/outputs/apk/debug/app-debug.apk
echo Done! App installed on emulator
```

Chạy: `.\mobile-build.bat`

## 📚 Tài Liệu Thêm

- **Capacitor Docs**: https://capacitorjs.com/docs
- **Android Studio Guide**: https://developer.android.com/studio/intro
- **adb Commands**: https://developer.android.com/tools/adb

---

## ⚡ Quy Trình Phát Triển Nhanh

**Mỗi lần bạn thay đổi code web**:

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Build và sync
npm run cap:android

# Cài lên emulator
adb install -r android/app/build/outputs/apk/debug/app-debug.apk
```

---

**Chúc mừng! Ứng dụng Travela của bạn đã sẵn sàng cho mobile!** 🎉
