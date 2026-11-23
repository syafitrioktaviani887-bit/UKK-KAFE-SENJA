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

const Register: React.FC = () => {
  const [nama, setNama] = useState('');
  const [noHp, setNoHp] = useState('');
  const [password, setPassword] = useState('');
  const [pesan, setPesan] = useState('');
  const [tampilToast, setTampilToast] = useState(false);
  const [loading, setLoading] = useState(false);

  const router = useIonRouter();

  const handleRegister = async () => {
    if (!nama.trim() || !noHp || !password) {
      setPesan('Semua data wajib diisi.');
      setTampilToast(true);
      return;
    }

    if (!/^[0-9]{10,20}$/.test(noHp)) {
      setPesan('Nomor HP harus 10–20 digit angka.');
      setTampilToast(true);
      return;
    }

    if (password.length < 8) {
      setPesan('Password minimal 8 karakter.');
      setTampilToast(true);
      return;
    }

    setLoading(true);

    try {
      const response = await fetch(`${API_URL}/pelanggan/register`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        body: JSON.stringify({
          nama_pelanggan: nama.trim(),
          no_hp: noHp,
          password,
        }),
      });

      const hasil = await response.json();

      if (!response.ok) {
        throw new Error(hasil.message || 'Registrasi gagal.');
      }

      // Login otomatis setelah daftar
      const loginResponse = await fetch(`${API_URL}/pelanggan/login`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        body: JSON.stringify({
          no_hp: noHp,
          password,
        }),
      });

      const hasilLogin = await loginResponse.json();

      if (!loginResponse.ok) {
        throw new Error(
          'Registrasi berhasil, tetapi login otomatis gagal. Silakan login manual.'
        );
      }

      // Simpan token dan data pelanggan
      localStorage.setItem('token_pelanggan', hasilLogin.token);
      localStorage.setItem(
        'data_pelanggan',
        JSON.stringify(hasilLogin.pelanggan)
      );

      // Tentukan halaman tujuan
      const halamanSebelumnya = localStorage.getItem(
        'halaman_setelah_login'
      );

      const tujuan = halamanSebelumnya === '/menu'
        ? '/menu'
        : '/home';

      localStorage.removeItem('halaman_setelah_login');

      setPesan('Registrasi berhasil! Selamat datang.');
      setTampilToast(true);

      setTimeout(() => {
        router.push(tujuan, 'root', 'replace');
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
        <div className="home-container auth-page register-page">
          <header className="home-header">
            <div>
              <h1>senja.</h1>
              <p>coffee & good days</p>
            </div>
          </header>

          <section className="menu-section auth-card">
            <h2>Daftar Akun Pelanggan</h2>

            <IonInput
              label="Nama Lengkap"
              labelPlacement="stacked"
              type="text"
              value={nama}
              onIonInput={(e) => setNama(e.detail.value || '')}
              placeholder="Masukkan nama lengkap"
            />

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
              placeholder="Minimal 8 karakter"
            />

            <IonButton
              expand="block"
              className="ion-margin-top"
              onClick={handleRegister}
              disabled={loading}
            >
              {loading ? <IonSpinner name="crescent" /> : 'Daftar'}
            </IonButton>

            <p className="auth-register-text">
              Sudah punya akun?
            </p>

            <IonButton
              expand="block"
              fill="outline"
              onClick={() => router.push('/login')}
            >
              Masuk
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

export default Register;
