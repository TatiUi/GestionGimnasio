import type { CapacitorConfig } from '@capacitor/cli';

const config: CapacitorConfig = {
  appId: 'com.gestiongimnasio.app',
  appName: 'GestionGimnasio',
  webDir: 'dist/presentation/browser',
  server: {
    androidScheme: 'http',
    cleartext: true
  }
};

export default config;
