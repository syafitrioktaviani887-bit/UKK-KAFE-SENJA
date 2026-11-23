import {
  IonContent,
  IonPage,
  IonInput,
  IonButton,
  IonToast,
  IonSpinner,
} from '@ionic/react';

import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import API_URL from '../services/api';
import './Home.css';

const LupaPassword: React.FC = () => {
  const navigate = useNavigate();

  const [noHp, setNoHp] = useState('');
  const [pesan, setPesan] = useState('');
  const [toast, setToast] = useState(false);
  const [loading, setLoading] = useState(false);

  const kirimPermintaan = async () => {
    if (!noHp.trim()) {
      setPesan('Nomor HP harus diisi.');
      setToast(true);
      return;
    }

    try {
      setLoading(true);

      const response = await fetch(
        `${API_URL}/pelanggan/request-reset-password`,
        {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
          },
          body: JSON.stringify({
            no_hp: noHp,
          }),
        }
      );

      const data = await response.json();

      if (!response.ok) {
        throw new Error(data.message || 'Permintaan gagal dikirim.');
      }

      setPesan(data.message);
      setToast(true);
      setNoHp('');
    } catch (error: unknown) {
      setPesan(
        error instanceof Error
          ? error.message
          : 'Terjadi kesalahan.'
      );
      setToast(true);
    } finally {
      setLoading(false);
    }
  };

  return (
    <IonPage>
      <IonContent fullscreen>
        <div className="home-container auth-page forgot-page">

          <header className="home-header">
            <div>
              <h1>senja.</h1>
              <p>coffee & good days</p>
            </div>
          </header>

          <section className="menu-section auth-card">
            <h2>Lupa Password?</h2>

            <p className="auth-description">
              Masukkan nomor HP yang terdaftar.
              Permintaan reset password akan dikirim ke kasir.
            </p>

            <IonInput
              label="Nomor HP"
              labelPlacement="stacked"
              type="tel"
              value={noHp}
              placeholder="Masukkan nomor HP"
              onIonInput={(e) => setNoHp(e.detail.value || '')}
            />

            <IonButton
              expand="block"
              className="ion-margin-top"
              onClick={kirimPermintaan}
              disabled={loading}
            >
              {loading ? (
                <IonSpinner name="crescent" />
              ) : (
                'Kirim Permintaan'
              )}
            </IonButton>

            <IonButton
              expand="block"
              fill="outline"
              onClick={() => navigate('/login')}
            >
              Kembali ke Login
            </IonButton>
          </section>

        </div>

        <IonToast
          isOpen={toast}
          message={pesan}
          duration={3000}
          onDidDismiss={() => setToast(false)}
        />
      </IonContent>
    </IonPage>
  );
};

export default LupaPassword;
