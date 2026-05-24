# 📱 TRAVELA - MOBILE APP CONVERSION GUIDE

## ✨ Chúng Tôi Đã Làm Gì Cho Bạn?

✅ **Cài đặt Capacitor** - Framework chuyên chuyển web app thành native mobile  
✅ **Cấu hình Android Project** - Thiết lập tất cả các file cần thiết  
✅ **Thêm Permissions & Security** - Network, camera, location, file access  
✅ **Tạo Build Scripts** - Tự động hóa quá trình build  
✅ **Viết Tài Liệu Chi Tiết** - Hướng dẫn cho mọi bước

## 📚 Tài Liệu Được Tạo

| File | Nội Dung |
|------|---------|
| **QUICK_START_MOBILE.md** | 🚀 Bắt đầu nhanh (5 phút) |
| **MOBILE_SETUP.md** | 📖 Hướng dẫn chi tiết (đầy đủ) |
| **TROUBLESHOOTING.md** | 🔧 Gỡ bỏ lỗi & debugging |
| **COMMANDS.md** | 📌 Tất cả lệnh quan trọng |
| **mobile-build.ps1** | ⚡ Script build tự động |

---

## 🎯 BƯỚC 1: CHUẨN BỊ HỆ THỐNG (15 phút)

Đọc: **[QUICK_START_MOBILE.md](./QUICK_START_MOBILE.md)** → Phần "🔍 Checking system requirements"

**Cần cài đặt**:
- ✅ Java JDK 11+
- ✅ Node.js + npm
- ✅ Android Studio + SDK 33+
- ✅ Biến môi trường (JAVA_HOME, ANDROID_SDK_ROOT)

**Kiểm tra**:
```bash
java -version
npm --version
node --version
```

---

## 🚀 BƯỚC 2: BUILD ỨNG DỤNG (5 phút)

### **Cách Dễ Nhất - Dùng Script**
```powershell
powershell -ExecutionPolicy Bypass -File mobile-build.ps1
```

### **Cách Thủ Công**

**Terminal 1** - Laravel Server:
```bash
php artisan serve
# Chạy trên http://localhost:8000
```

**Terminal 2** - Build Mobile:
```bash
npm run cap:android
cd android
./gradlew assembleDebug
# APK sẽ được tạo tại: android/app/build/outputs/apk/debug/app-debug.apk
```

---

## 📱 BƯỚC 3: CHẠY TRÊN EMULATOR (10 phút)

### 3.1 Tạo Máy Ảo (nếu chưa có)
```bash
# Android Studio → Device Manager → Create Device
# Chọn: Pixel 5, API 33, arm64-v8a
```

### 3.2 Khởi Động Emulator
```bash
emulator -avd Pixel_5_API_33
# Chờ cho desktop emulator hiển thị
```

### 3.3 Cài App
```bash
adb devices  # Kiểm tra emulator đã sẵn sàng

# Cài APK
adb install -r android/app/build/outputs/apk/debug/app-debug.apk
```

### 3.4 Chạy Ứng Dụng
- Tìm icon **"Travela"** trên emulator
- **Click** để mở
- ✅ App đang load từ Laravel server!

---

## 🎁 BƯỚC 4: TẢI APK

File APK sẵn sàng tại:
```
android/app/build/outputs/apk/debug/app-debug.apk
```

**Bạn có thể**:
- 📧 Gửi file cho bạn bè
- 📲 Cài trên điện thoại Android thực tế
- 📦 Upload lên Google Play Store (sau khi release)

---

## 🔄 QUY TRÌNH PHÁT TRIỂN

Mỗi lần thay đổi code:

```bash
# Chạy 1 lần:
npm run cap:android
adb install -r android/app/build/outputs/apk/debug/app-debug.apk

# Reload app trên emulator: Ctrl+R
```

---

## 🆘 TROUBLESHOOTING

### Lỗi Build
👉 Xem: **[TROUBLESHOOTING.md](./TROUBLESHOOTING.md)**

### Lỗi Network/App Won't Load
1. Kiểm tra Laravel chạy: `php artisan serve`
2. Kiểm tra emulator online: Settings → Network
3. Xem logs: `adb logcat`

### APK Không Cài Được
```bash
adb uninstall com.travela.app
adb install -r android/app/build/outputs/apk/debug/app-debug.apk
```

---

## 📋 QUICK REFERENCE

```bash
# Setup
npm install && npm run cap:android

# Server
php artisan serve

# Emulator
emulator -avd Pixel_5_API_33

# Build APK
cd android && ./gradlew assembleDebug

# Install
adb install -r android/app/build/outputs/apk/debug/app-debug.apk

# Logs
adb logcat
```

Đầy đủ lệnh: **[COMMANDS.md](./COMMANDS.md)**

---

## 📖 THAM KHẢO

- **Setup Chi Tiết**: [MOBILE_SETUP.md](./MOBILE_SETUP.md)
- **Bắt Đầu Nhanh**: [QUICK_START_MOBILE.md](./QUICK_START_MOBILE.md)
- **Gỡ Bỏ Lỗi**: [TROUBLESHOOTING.md](./TROUBLESHOOTING.md)
- **Tất Cả Lệnh**: [COMMANDS.md](./COMMANDS.md)

---

## ✅ CHECKLIST HOÀN TẤT

- [ ] Cài Java, Android Studio, Node.js
- [ ] Thiết lập environment variables
- [ ] Chạy `npm install`
- [ ] Tạo AVD (emulator)
- [ ] Build APK: `npm run cap:android`
- [ ] Cài lên emulator: `adb install ...`
- [ ] App chạy thành công trên emulator
- [ ] Có thể cài APK trên điện thoại thực

---

## 🎯 TIẾP THEO (Optional)

Sau khi hoàn tất:

1. **Test trên nhiều devices**
   - Tạo AVDs với API levels khác nhau
   - Test giao diện responsive

2. **Production Build**
   ```bash
   cd android
   ./gradlew assembleRelease
   ```

3. **Đăng lên Google Play**
   - Tạo Google Play Developer account
   - Upload signed APK
   - Viết mô tả & ảnh chụp

4. **Tối Ưu Hóa**
   - Giảm dung lượng APK
   - Cải thiện tốc độ load
   - Test trên network chậm

---

## 💬 TƯ VẤN

**Q: Làm sao để cập nhật app trên emulator?**  
A: Thay đổi code → `npm run cap:android` → `adb install -r ...`

**Q: Có thể build cho iOS không?**  
A: Có! Chạy `npx cap add ios` (Mac required)

**Q: APK có dung lượng bao nhiêu?**  
A: Thường 40-100 MB (tùy vào assets)

**Q: Có thể chạy offline không?**  
A: Cần sửa code để cache data (xem Capacitor Storage API)

---

## 🎉 HOÀN TẤT!

Ứng dụng Travela của bạn đã sẵn sàng cho mobile! 

**Tiếp theo**: Đọc hướng dẫn chi tiết hoặc bắt đầu ngay với script build.

---

**Cần giúp?** Xem phần troubleshooting hoặc liên hệ hỗ trợ.
