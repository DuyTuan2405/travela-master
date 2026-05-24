# 📌 CÁC LỆNH QUAN TRỌNG - CHEAT SHEET

## 🚀 QUICK COMMANDS

### Khởi Động (Mỗi lần làm việc)

```bash
# Terminal 1: Laravel Server
php artisan serve

# Terminal 2: Mobile Build
npm run cap:android
cd android && ./gradlew assembleDebug
adb install -r android/app/build/outputs/apk/debug/app-debug.apk

# Terminal 3: Emulator
emulator -avd Pixel_5_API_33
```

---

## 📦 SETUP COMMANDS

```bash
# Cài đặt dependencies
npm install
composer install

# Tạo .env file
cp .env.example .env

# Tạo application key
php artisan key:generate

# Setup Capacitor
npm install @capacitor/core @capacitor/cli @capacitor/android

# Thêm Android platform
npx cap add android

# Sync assets
npx cap sync android
```

---

## 🏗️ BUILD COMMANDS

```bash
# Build web assets
npm run build

# Sync Android
npm run cap:android

# Clean Android build
cd android && ./gradlew clean

# Build APK Debug (for emulator)
cd android && ./gradlew assembleDebug

# Build APK Release (for production)
cd android && ./gradlew assembleRelease

# Open Android Studio
npx cap open android
```

---

## 📱 ANDROID COMMANDS

```bash
# List AVDs
emulator -list-avds

# Start emulator
emulator -avd Pixel_5_API_33

# List connected devices
adb devices

# Install APK
adb install -r android/app/build/outputs/apk/debug/app-debug.apk

# Uninstall app
adb uninstall com.travela.app

# Clear app data
adb shell pm clear com.travela.app

# View logs
adb logcat

# Push file to emulator
adb push myfile.txt /sdcard/Download/

# Pull file from emulator
adb pull /sdcard/Download/myfile.txt
```

---

## 🔧 ENVIRONMENT VARIABLES (Windows)

```powershell
# Set Java home
[Environment]::SetEnvironmentVariable('JAVA_HOME', 'C:\Program Files\Java\jdk-11', 'User')

# Set Android SDK root
[Environment]::SetEnvironmentVariable('ANDROID_SDK_ROOT', 'C:\Users\[username]\AppData\Local\Android\Sdk', 'User')
[Environment]::SetEnvironmentVariable('ANDROID_HOME', 'C:\Users\[username]\AppData\Local\Android\Sdk', 'User')

# Verify
echo $env:JAVA_HOME
echo $env:ANDROID_SDK_ROOT
```

---

## 🧹 CLEAN UP COMMANDS

```bash
# Remove node_modules
rm -r node_modules
npm install

# Remove Android build cache
cd android && ./gradlew clean

# Remove all APKs
rm -r android/app/build/outputs/apk/

# Full reset (danger!)
rm -r android/
npx cap add android
npx cap sync android
```

---

## 🐛 DEBUGGING COMMANDS

```bash
# View detailed logs
adb logcat -s "Travela\|Capacitor\|chromium\|WebKit"

# Monitor specific process
adb logcat | grep "com.travela.app"

# Export logs
adb logcat > logs.txt

# Monitor network
adb shell netstat -an

# Check app permissions
adb shell pm list permissions | grep travela
```

---

## 📊 UTILITY COMMANDS

```bash
# Check npm version
npm --version

# Check Node version
node --version

# Check Java version
java -version

# Check gradle version
cd android && ./gradlew --version

# Check total project size
du -sh .

# Check Android SDK version
android list sdk
```

---

## 🔑 KEYSTORE COMMANDS (Release Build)

```bash
# Generate keystore (one time only)
keytool -genkey -v -keystore travela-release-key.keystore \
  -keyalg RSA -keysize 2048 -validity 10000 -alias travela-key

# Sign APK manually
jarsigner -verbose -sigalg MD5withRSA -digestalg SHA1 \
  -keystore travela-release-key.keystore \
  app-release-unsigned.apk travela-key

# Verify signed APK
jarsigner -verify app-release.apk
```

---

## 📱 CREATE AVD (Emulator)

```bash
# Interactive mode
avdmanager create avd -n Pixel_5 -k "system-images;android-33;default;arm64-v8a" -d "Pixel 5"

# List all system images
sdkmanager --list_installed

# Install system image
sdkmanager "system-images;android-33;default;arm64-v8a"
```

---

## 💾 FILE PATHS

| Item | Path |
|------|------|
| Laravel Server | http://localhost:8000 |
| Emulator Host | http://10.0.2.2:8000 |
| APK (Debug) | `android/app/build/outputs/apk/debug/app-debug.apk` |
| APK (Release) | `android/app/build/outputs/apk/release/app-release.apk` |
| Capacitor Config | `capacitor.config.ts` |
| Android Manifest | `android/app/src/main/AndroidManifest.xml` |
| Android SDK | `C:\Users\[username]\AppData\Local\Android\Sdk` |
| Java Home | `C:\Program Files\Java\jdk-11` |

---

## ⚡ ALIASES (Optional - Save in .bashrc or .profile)

```bash
# Laravel
alias artisan='php artisan'
alias serve='php artisan serve'

# Mobile
alias cap:sync='npm run cap:android'
alias cap:build='cd android && ./gradlew assembleDebug'
alias emu:start='emulator -avd Pixel_5_API_33'
alias adb:devices='adb devices'
alias adb:install='adb install -r android/app/build/outputs/apk/debug/app-debug.apk'
alias adb:logs='adb logcat'
```

Usage:
```bash
serve          # Instead of: php artisan serve
cap:sync       # Instead of: npm run cap:android
cap:build      # Instead of: cd android && ./gradlew assembleDebug
```

---

## 📖 QUICK REFERENCE

| Task | Command |
|------|---------|
| Setup | `npm install && composer install` |
| Build | `npm run cap:android` |
| Start Server | `php artisan serve` |
| Emulator | `emulator -avd Pixel_5_API_33` |
| Install App | `adb install -r android/app/build/outputs/apk/debug/app-debug.apk` |
| View Logs | `adb logcat` |
| Uninstall | `adb uninstall com.travela.app` |

---

**Save this file for quick reference!** 📌
