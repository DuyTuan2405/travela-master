# Mobile Build Script for Travela App
# Run: powershell -ExecutionPolicy Bypass -File mobile-build.ps1

Write-Host "`n╔════════════════════════════════════════════╗" -ForegroundColor Cyan
Write-Host "║  TRAVELA ANDROID APP BUILD SCRIPT         ║" -ForegroundColor Cyan
Write-Host "╚════════════════════════════════════════════╝`n" -ForegroundColor Cyan

# Check requirements
Write-Host "🔍 Checking system requirements..." -ForegroundColor Yellow

$nodeCheck = npm --version 2>$null
if (-not $nodeCheck) {
    Write-Host "❌ npm not found! Install Node.js from https://nodejs.org/" -ForegroundColor Red
    exit 1
}
Write-Host "✓ npm version: $nodeCheck" -ForegroundColor Green

$javaCheck = java -version 2>&1 | Select-Object -First 1
if (-not $javaCheck) {
    Write-Host "❌ Java not found! Install JDK from https://adoptium.net/" -ForegroundColor Red
    exit 1
}
Write-Host "✓ Java detected" -ForegroundColor Green

$gradleCheck = where.exe gradle 2>$null
if (-not $gradleCheck) {
    Write-Host "⚠️  Gradle wrapper will be used" -ForegroundColor Yellow
}

Write-Host "`n📦 Step 1: Installing dependencies..." -ForegroundColor Yellow
npm install
if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ npm install failed!" -ForegroundColor Red
    exit 1
}

Write-Host "`n🔧 Step 2: Building web assets..." -ForegroundColor Yellow
npm run build
if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ Web build failed!" -ForegroundColor Red
    exit 1
}

Write-Host "`n📱 Step 3: Syncing with Android..." -ForegroundColor Yellow
npx cap sync android
if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ Capacitor sync failed!" -ForegroundColor Red
    exit 1
}

Write-Host "`n🔨 Step 4: Building APK..." -ForegroundColor Yellow
Push-Location android

if (Test-Path "gradlew.bat") {
    .\gradlew.bat assembleDebug
} else {
    gradle assembleDebug
}

if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ APK build failed!" -ForegroundColor Red
    Pop-Location
    exit 1
}
Pop-Location

Write-Host "`n✅ Build complete!" -ForegroundColor Green
Write-Host "📍 APK location: android/app/build/outputs/apk/debug/app-debug.apk" -ForegroundColor Cyan

Write-Host "`n📱 Checking for connected devices/emulators..." -ForegroundColor Yellow
$devices = adb devices
Write-Host $devices

Write-Host "`n🚀 Would you like to install the APK? (y/n)" -ForegroundColor Yellow
$response = Read-Host

if ($response -eq "y" -or $response -eq "Y") {
    Write-Host "`n📲 Installing APK..." -ForegroundColor Yellow
    adb install -r android/app/build/outputs/apk/debug/app-debug.apk
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host "`n✅ APK installed successfully!" -ForegroundColor Green
        Write-Host "`nℹ️  Make sure Laravel server is running: php artisan serve" -ForegroundColor Cyan
    } else {
        Write-Host "`n❌ Installation failed!" -ForegroundColor Red
    }
} else {
    Write-Host "`nℹ️  To install later, run:" -ForegroundColor Cyan
    Write-Host "   adb install -r android/app/build/outputs/apk/debug/app-debug.apk" -ForegroundColor Cyan
}

Write-Host "`n" -ForegroundColor Cyan
