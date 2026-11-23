import { useEffect, useState } from 'react';
import { IonContent, IonPage, IonSpinner, useIonRouter } from '@ionic/react';
import API_URL from '../services/api';
import './Home.css';

interface Menu {
  id_menu: number;
  nama_menu: string;
  kategori: string;
  deskripsi: string | null;
  harga: string | number;
}

const Home: React.FC = () => {
  const router = useIonRouter();
  const [menuFavorit, setMenuFavorit] = useState<Menu[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  const bukaMenu = () => router.push('/menu');
  const bukaProfil = () => router.push('/profil');

  useEffect(() => {
    const ambilMenu = async () => {
      try {
        const response = await fetch(`${API_URL}/pelanggan/menu`, {
          headers: {
            Accept: 'application/json',
          },
        });

        if (!response.ok) {
          throw new Error('Gagal mengambil data menu.');
        }

        const hasil = await response.json();
        setMenuFavorit(hasil.data);
      } catch (err) {
        setError('Menu belum dapat dimuat. Periksa koneksi server.');
      } finally {
        setLoading(false);
      }
    };

    ambilMenu();
  }, []);

  return (
    <IonPage>
      <IonContent fullscreen>
        <div className="home-container">

          {/* HEADER KEDAI */}
          <header className="home-header">
            <div>
              <h1>KEDAI KOPI SENJA.</h1>
              <p>coffee & good days</p>
            </div>

            <span
              className="profile-icon"
              onClick={bukaProfil}
              role="button"
              tabIndex={0}
              aria-label="Buka profil"
            >
              👤
            </span>
          </header>

          {/* SAMBUTAN */}
          <section className="welcome-card">
            <p>SELAMAT DATANG ☕</p>
            <h2>Nikmati harimu dengan secangkir kopi.</h2>
            <span>Temukan menu favoritmu hari ini.</span>
          </section>

          {/* MENU FAVORIT */}
          <section className="menu-section">
            <div className="section-heading">
              <h2>Menu favorit</h2>

              <span
                onClick={bukaMenu}
                role="button"
                tabIndex={0}
              >
                Lihat semua
              </span>
            </div>

            {loading && <IonSpinner name="crescent" />}

            {error && <p>{error}</p>}

            {!loading && !error && (
              <div className="menu-grid">
                {menuFavorit.slice(0, 4).map((menu) => (
                  <div className="menu-card" key={menu.id_menu}>
                    <div className="menu-info">
                      <h3>{menu.nama_menu}</h3>
                      <p>{menu.deskripsi || menu.kategori}</p>
                      <strong>
                        Rp{Number(menu.harga).toLocaleString('id-ID')}
                      </strong>
                    </div>
                  </div>
                ))}
              </div>
            )}
          </section>

          {/* NAVIGASI BAWAH */}
          <nav className="bottom-nav">
            <div className="nav-item active">
              <span>⌂</span>
              <small>Beranda</small>
            </div>

            <div className="nav-item" onClick={bukaMenu}>
              <span>☕</span>
              <small>Menu</small>
            </div>

            <div
              className="nav-item"
              onClick={() => router.push('/pesanan')}
            >
              <span>▤</span>
              <small>Pesanan</small>
            </div>

            <div className="nav-item" onClick={bukaProfil}>
              <span>♙</span>
              <small>Profil</small>
            </div>
          </nav>

        </div>
      </IonContent>
    </IonPage>
  );
};

export default Home;
