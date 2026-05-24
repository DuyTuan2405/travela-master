# 🚀 TRAVELA MOBILE - HƯỚNG DẪN NHANH

## Bạn đã cài đặt mọi thứ chưa? ✅

Trước khi bắt đầu, hãy kiểm tra:

- [ ] **Java JDK 11+** - `java -version`
- [ ] **Node.js + npm** - `npm --version`
- [ ] **Android Studio** - Cài SDK Platform 33+
- [ ] **Biến môi trường** - `JAVA_HOME`, `ANDROID_SDK_ROOT`, `ANDROID_HOME`

**Chưa cài?** Đọc phần **Yêu Cầu Hệ Thống** trong `MOBILE_SETUP.md`

---

## 🎯 BƯỚC 1: KHỞI ĐỘNG (2 phút)

Mở **2 Terminal**:

### Terminal 1️⃣ - Laravel Server
```bash
php artisan serve
# Output: http://localhost:8000
```
**Đừng đóng terminal này!** *(Backend cần chạy để app hoạt động)*

### Terminal 2️⃣ - Build Mobile App
```bash
# Cách 1: Dùng script (dễ nhất)
powershell -ExecutionPolicy Bypass -File mobile-build.ps1

# Cách 2: Chạy lệnh thủ công
npm install
npm run cap:android
cd android
./gradlew assembleDebug
cd ..
```

**Kết quả**: File `android/app/build/outputs/apk/debug/app-debug.apk`

---

## 📱 BƯỚC 2: CHẠY TRÊN EMULATOR (3 phút)

### 2.1 Tạo máy ảo (nếu chưa có)
1. Mở **Android Studio**
2. **Tools → Device Manager**
3. **Create Device** → **Pixel 5** → **API 33** → **Finish**

### 2.2 Khởi động emulator
```bash
emulator -avd Pixel_5_API_33
# Chờ cho đến khi desktop hiển thị (~1-2 phút lần đầu)
```

### 2.3 Cài app
```bash
# Terminal 3️⃣
adb devices  # Kiểm tra emulator có sẵn sàng không
adb install -r android/app/build/outputs/apk/debug/app-debug.apk
```

### 2.4 Chạy app
- Tìm icon "Travela" trên emulator → **Click**
- ✅ Ứng dụng đang load!

---

## 🎁 BƯỚC 3: TẢI APK (để cài trên điện thoại thực)

Tìm file APK tại:
```
android/app/build/outputs/apk/debug/app-debug.apk
```

**Gửi file này cho bạn bè hoặc cài trên điện thoại của bạn!**

---

## ⚡ TIPS PHÁT TRIỂN

Mỗi lần thay đổi code web:

```bash
# Chạy một lần duy nhất:
npm run cap:android
adb install -r android/app/build/outputs/apk/debug/app-debug.apk

# Reload app trên emulator (Ctrl+R hoặc xóa cache)
```

---

## 🔴 COMMON ISSUES

| Vấn đề | Giải pháp |
|--------|----------|
| "Unable to find emulator" | Chạy: `emulator -avd Pixel_5_API_33` |
| "No devices found" | `adb devices` - Chờ emulator khởi động hoàn toàn |
| "App won't load" | Kiểm tra Laravel server chạy: `php artisan serve` |
| "Build failed" | Chạy: `cd android && ./gradlew clean assembleDebug` |

---

## 📖 CHI TIẾT HƠNでTÀI liệu Đầy Đủ

Xem: **[MOBILE_SETUP.md](./MOBILE_SETUP.md)** để có hướng dẫn chi tiết

---

## 🎉 HOÀN TẤT!

Khi mọi thứ hoạt động:
- ✅ App chạy trên emulator
- ✅ Giao diện responsive trên mobile
- ✅ Có thể build APK

**Tiếp theo**: Cấu hình triển khai production, test trên điện thoại thực, đăng lên Google Play Store

---

**Cần giúp?** Kiểm tra lại `MOBILE_SETUP.md` phần **Troubleshooting**
