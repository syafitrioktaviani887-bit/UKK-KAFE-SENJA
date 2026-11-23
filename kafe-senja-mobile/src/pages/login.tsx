import { useState } from 'react';
import {
  IonContent,
  IonPage,
  IonInput,
  IonButton,
  IonToast,
  IonSpinner,
} from '@ionic/react';
import { useIonRouter } from '@ionic/react';
import API_URL from '../services/api';
import './Home.css';

const Login: React.FC = () => {
  const [noHp, setNoHp] = useState('');
  const [password, setPassword] = useState('');
  const [pesan, setPesan] = useState('');
  const [tampilToast, setTampilToast] = useState(false);
  const [loading, setLoading] = useState(false);

  const router = useIonRouter();

  const handleLogin = async () => {
    if (!noHp || !password) {
      setPesan('Nomor HP dan password wajib diisi.');
      setTampilToast(true);
      return;
    }

    setLoading(true);

    try {
      const response = await fetch(`${API_URL}/pelanggan/login`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        body: JSON.stringify({
          no_hp: noHp,
          password: password,
        }),
      });

      const hasil = await response.json();

      if (!response.ok) {
        throw new Error(hasil.message || 'Login gagal.');
      }

      localStorage.setItem('token_pelanggan', hasil.token);
      localStorage.setItem(
        'data_pelanggan',
        JSON.stringify(hasil.pelanggan)
      );

      setPesan(hasil.message || 'Login berhasil.');
      setTampilToast(true);

      // Kembali ke Menu jika login berasal dari proses pemesanan.
      const halamanSebelumnya = localStorage.getItem(
        'halaman_setelah_login'
      );

      const tujuan = halamanSebelumnya === '/menu'
        ? '/menu'
        : '/home';

      localStorage.removeItem('halaman_setelah_login');

      setTimeout(() => {
        router.push('/menu', 'root', 'replace');
      }, 1000);

    } catch (error) {
      setPesan(
        error instanceof Error
          ? error.message
          : 'Tidak dapat terhubung ke server.'
      );
      setTampilToast(true);
    } finally {
      setLoading(false);
    }
  };

  return (
    <IonPage>
      <IonContent fullscreen>
        <div className="home-container auth-page login-page">

          <header className="home-header">
            <div>
              <h1>senja.</h1>
              <p>coffee & good days</p>
            </div>
          </header>

          <section className="menu-section auth-card">
            <h2>Login Pelanggan</h2>

            <IonInput
              label="Nomor HP"
              labelPlacement="stacked"
              type="tel"
              value={noHp}
              onIonInput={(e) => setNoHp(e.detail.value || '')}
              placeholder="Masukkan nomor HP"
            />

            <IonInput
              label="Password"
              labelPlacement="stacked"
              type="password"
              value={password}
              onIonInput={(e) => setPassword(e.detail.value || '')}
              placeholder="Masukkan password"
            />

            <div className="auth-forgot">
              <IonButton
                fill="clear"
                size="small"
                onClick={() => router.push('/lupa-password', 'forward')}
              >
                Lupa Password?
              </IonButton>
            </div>

            <IonButton
              expand="block"
              className="ion-margin-top"
              onClick={handleLogin}
              disabled={loading}
            >
              {loading ? (
                <IonSpinner name="crescent" />
              ) : (
                'Masuk'
              )}
            </IonButton>

            <p className="auth-register-text">
              Belum punya akun?
            </p>

            <IonButton
              expand="block"
              fill="outline"
              onClick={() => router.push('/register', 'forward')}
            >
              Daftar Sekarang
            </IonButton>
          </section>

        </div>

        <IonToast
          isOpen={tampilToast}
          message={pesan}
          duration={2500}
          onDidDismiss={() => setTampilToast(false)}
        />
      </IonContent>
    </IonPage>
  );
};

export default Login;
