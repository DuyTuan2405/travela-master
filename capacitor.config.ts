import { CapacitorConfig } from '@capacitor/cli';

const config: CapacitorConfig = {
  appId: 'com.travela.app',
  appName: 'Travela',
  webDir: 'public',
  server: {
    androidScheme: 'https',
    url: 'http://10.0.2.2:8000', // Android emulator default host IP
    cleartext: true,
  },
  plugins: {
    SplashScreen: {
      launchShowDuration: 0,
    },
  },
};

export default config;
