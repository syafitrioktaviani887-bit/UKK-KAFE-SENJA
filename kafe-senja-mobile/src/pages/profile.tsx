import { useState } from 'react';
import { useIonRouter } from '@ionic/react';
import {
  IonContent,
  IonPage,
  IonButton,
  IonAlert,
  IonInput,
  IonToast,
} from '@ionic/react';
import API_URL from '../services/api';
import './Home.css';

const Profil: React.FC = () => {
  const router = useIonRouter();

  const [pelanggan] = useState(() => {
    const data = localStorage.getItem('data_pelanggan');

    try {
      return data ? JSON.parse(data) : null;
    } catch {
      return null;
    }
  });

  const [tampilAlert, setTampilAlert] = useState(false);
  const [passwordLama, setPasswordLama] = useState('');
  const [passwordBaru, setPasswordBaru] = useState('');
  const [konfirmasiPassword, setKonfirmasiPassword] = useState('');
  const [pesan, setPesan] = useState('');
  const [tampilToast, setTampilToast] = useState(false);
  const [loading, setLoading] = useState(false);

  const handleGantiPassword = async () => {
    if (!passwordLama || !passwordBaru || !konfirmasiPassword) {
      setPesan('Semua kolom password wajib diisi.');
      setTampilToast(true);
      return;
    }

    if (passwordBaru.length < 8) {
      setPesan('Password baru minimal 8 karakter.');
      setTampilToast(true);
      return;
    }

    if (passwordBaru !== konfirmasiPassword) {
      setPesan('Konfirmasi password tidak sama.');
      setTampilToast(true);
      return;
    }

    setLoading(true);

    try {
      const token = localStorage.getItem('token_pelanggan');

      const response = await fetch(
        `${API_URL}/pelanggan/change-password`,
        {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            Authorization: `Bearer ${token}`,
          },
          body: JSON.stringify({
            password_lama: passwordLama,
            password_baru: passwordBaru,
            password_baru_confirmation: konfirmasiPassword,
          }),
        }
      );

      const hasil = await response.json();

      if (!response.ok) {
        throw new Error(hasil.message || 'Gagal mengganti password.');
      }

      setPasswordLama('');
      setPasswordBaru('');
      setKonfirmasiPassword('');

      setPesan('Password berhasil diganti!');
      setTampilToast(true);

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

  const handleLogout = () => {
    localStorage.removeItem('token_pelanggan');
    localStorage.removeItem('data_pelanggan');
    router.push('/login', 'root', 'replace');
  };

  return (
    <IonPage>
      <IonContent fullscreen>
        <div className="home-container">
          <header className="home-header">
            <div>
              <h1>senja.</h1>
              <p>coffee & good days</p>
            </div>
          </header>

          <section className="menu-section">
            <h2>Profil Saya</h2>

            {pelanggan ? (
              <>
                <h3>Selamat Datang!</h3>

                <p>Nama Lengkap</p>
                <h3>{pelanggan.nama_pelanggan}</h3>

                <p>Nomor HP</p>
                <h3>{pelanggan.no_hp}</h3>

                <hr />

                <h2>Ganti Password</h2>

                <IonInput
                  label="Password Lama"
                  labelPlacement="stacked"
                  type="password"
                  value={passwordLama}
                  onIonInput={(e) =>
                    setPasswordLama(e.detail.value || '')
                  }
                  placeholder="Masukkan password lama"
                />

                <IonInput
                  label="Password Baru"
                  labelPlacement="stacked"
                  type="password"
                  value={passwordBaru}
                  onIonInput={(e) =>
                    setPasswordBaru(e.detail.value || '')
                  }
                  placeholder="Minimal 8 karakter"
                />

                <IonInput
                  label="Konfirmasi Password Baru"
                  labelPlacement="stacked"
                  type="password"
                  value={konfirmasiPassword}
                  onIonInput={(e) =>
                    setKonfirmasiPassword(e.detail.value || '')
                  }
                  placeholder="Ulangi password baru"
                />

                <IonButton
                  expand="block"
                  className="ion-margin-top"
                  onClick={handleGantiPassword}
                  disabled={loading}
                >
                  {loading ? 'Menyimpan...' : 'Simpan Password Baru'}
                </IonButton>

                <IonButton
                  expand="block"
                  color="danger"
                  className="ion-margin-top"
                  onClick={() => setTampilAlert(true)}
                >
                  Keluar
                </IonButton>
              </>
            ) : (
              <>
                <p>Silakan login untuk melihat profil.</p>

                <IonButton
                  expand="block"
                  onClick={() => router.push('/login')}
                >
                  Login
                </IonButton>
              </>
            )}
          </section>
        </div>

        <IonToast
          isOpen={tampilToast}
          message={pesan}
          duration={2500}
          onDidDismiss={() => setTampilToast(false)}
        />

        <IonAlert
          isOpen={tampilAlert}
          header="Konfirmasi Logout"
          message="Apakah kamu yakin ingin keluar dari akun?"
          buttons={[
            {
              text: 'Batal',
              role: 'cancel',
            },
            {
              text: 'Keluar',
              role: 'confirm',
              handler: handleLogout,
            },
          ]}
          onDidDismiss={() => setTampilAlert(false)}
        />
      </IonContent>
    </IonPage>
  );
};

export default Profil;
