import { useEffect, useState } from 'react';
import {
  IonContent,
  IonPage,
  IonSpinner,
  IonButton,
  IonSelect,
  IonSelectOption,
  IonToast,
} from '@ionic/react';
import { useIonRouter } from '@ionic/react';
import API_URL from '../services/api';
import './Home.css';

interface MenuItem {
  id_menu: number;
  nama_menu: string;
  kategori: string;
  deskripsi: string | null;
  harga: string | number;
}

interface ItemKeranjang {
  menu: MenuItem;
  jumlah: number;
}

const Menu: React.FC = () => {
  const [menus, setMenus] = useState<MenuItem[]>([]);
  const [keranjang, setKeranjang] = useState<ItemKeranjang[]>(() => {
    try {
      const data = localStorage.getItem('keranjang_pelanggan');
      return data ? JSON.parse(data) : [];
    } catch {
      return [];
    }
  });

  const [loading, setLoading] = useState(true);
  const [proses, setProses] = useState(false);
  const [error, setError] = useState('');
  const [meja, setMeja] = useState<number>(1);
  const [pembayaran, setPembayaran] = useState('Tunai');
  const [pesan, setPesan] = useState('');
  const [tampilToast, setTampilToast] = useState(false);

  const router = useIonRouter();

  useEffect(() => {
    localStorage.setItem(
      'keranjang_pelanggan',
      JSON.stringify(keranjang)
    );
  }, [keranjang]);

  const sudahLogin = !!localStorage.getItem('token_pelanggan');

  const logout = () => {
  localStorage.removeItem('token_pelanggan');
  localStorage.removeItem('data_pelanggan');

  window.location.href = '/menu';
  };

  useEffect(() => {
    const ambilMenu = async () => {
      try {
        const response = await fetch(`${API_URL}/pelanggan/menu`, {
          headers: { Accept: 'application/json' },
        });

        if (!response.ok) {
          throw new Error('Gagal mengambil menu.');
        }

        const hasil = await response.json();
        setMenus(hasil.data);
      } catch {
        setError('Menu belum dapat dimuat.');
      } finally {
        setLoading(false);
      }
    };

    ambilMenu();
  }, []);

  const tambahMenu = (menu: MenuItem) => {
    setKeranjang((sebelumnya) => {
      const ada = sebelumnya.find(
        (item) => item.menu.id_menu === menu.id_menu
      );

      if (ada) {
        return sebelumnya.map((item) =>
          item.menu.id_menu === menu.id_menu
            ? { ...item, jumlah: item.jumlah + 1 }
            : item
        );
      }

      return [...sebelumnya, { menu, jumlah: 1 }];
    });
  };

  const ubahJumlah = (id: number, perubahan: number) => {
    setKeranjang((sebelumnya) =>
      sebelumnya
        .map((item) =>
          item.menu.id_menu === id
            ? { ...item, jumlah: item.jumlah + perubahan }
            : item
        )
        .filter((item) => item.jumlah > 0)
    );
  };

  const subtotal = keranjang.reduce(
    (total, item) =>
      total + Number(item.menu.harga) * item.jumlah,
    0
  );

  const formatRupiah = (angka: number) =>
    'Rp' + angka.toLocaleString('id-ID');

  const buatPesanan = async () => {
    if (keranjang.length === 0) {
      setPesan('Pilih menu terlebih dahulu.');
      setTampilToast(true);
      return;
    }

    const token = localStorage.getItem('token_pelanggan');

    if (!token) {
      localStorage.setItem('halaman_setelah_login', '/menu');
      router.push('/login', 'forward');
      return;
    }

    setProses(true);

    try {
      const response = await fetch(`${API_URL}/pelanggan/pesanan`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
          Authorization: `Bearer ${token}`,
        },
        body: JSON.stringify({
          nomor_meja: meja,
          metode_pembayaran: pembayaran,
          menu: keranjang.map((item) => ({
            id_menu: item.menu.id_menu,
            jumlah: item.jumlah,
          })),
        }),
      });

      const hasil = await response.json();

      if (!response.ok) {
        throw new Error(
          hasil.errors?.stok?.[0] ||
          hasil.errors?.pesanan?.[0] ||
          hasil.errors?.menu?.[0] ||
          hasil.message ||
          'Pesanan gagal dibuat.'
        );
      }

      setKeranjang([]);
      localStorage.removeItem('keranjang_pelanggan');

      setPesan('Pesanan berhasil dibuat!');
      setTampilToast(true);

      setTimeout(() => {
        router.push('/riwayat-pesanan', 'root', 'replace');
      }, 1000);

    } catch (error) {
      setPesan(
        error instanceof Error
          ? error.message
          : 'Tidak dapat terhubung ke server.'
      );
      setTampilToast(true);
    } finally {
      setProses(false);
    }
  };

  return (
    <IonPage>
      <IonContent fullscreen>
        <div className="home-container">
          
          <header className="home-header">
  <div>
    <h1>KEDAI KOPI SENJA.</h1>
    <p>coffee & good days</p>
  </div>

  {sudahLogin && (
    <div>
      <IonButton
        size="small"
        onClick={() => router.push('/riwayat-pesanan')}
      >
        Riwayat Pesanan
      </IonButton>

      <IonButton
        size="small"
        color="medium"
        fill="outline"
        onClick={logout}
      >
        Logout
      </IonButton>
    </div>
  )}
</header>

          <section className="menu-section">
            <div className="section-heading">
              <h2>Semua Menu</h2>
            </div>

            {loading && <IonSpinner name="crescent" />}
            {error && <p>{error}</p>}

            {!loading && !error && (
              <div className="menu-grid">
                {menus.map((menu) => (
                  <div className="menu-card" key={menu.id_menu}>
                    <div className="menu-info">
                      <h3>{menu.nama_menu}</h3>
                      <p>{menu.deskripsi || menu.kategori}</p>
                      <strong>
                        {formatRupiah(Number(menu.harga))}
                      </strong>

                      <IonButton
                        expand="block"
                        size="small"
                        onClick={() => tambahMenu(menu)}
                      >
                        + Tambah
                      </IonButton>
                    </div>
                  </div>
                ))}
              </div>
            )}
          </section>

          <section className="menu-section">
            <div className="section-heading">
              <h2>Keranjang Saya</h2>
            </div>

            {keranjang.length === 0 ? (
              <p>Belum ada menu yang dipilih.</p>
            ) : (
              keranjang.map((item) => (
                <div className="menu-card" key={item.menu.id_menu}>
                  <div className="menu-info">
                    <h3>{item.menu.nama_menu}</h3>
                    <p>{formatRupiah(Number(item.menu.harga))}</p>

                    <div style={{
                      display: 'flex',
                      alignItems: 'center',
                      gap: '12px',
                    }}>
                      <IonButton
                        size="small"
                        fill="outline"
                        onClick={() => ubahJumlah(item.menu.id_menu, -1)}
                      >
                        -
                      </IonButton>

                      <strong>{item.jumlah}</strong>

                      <IonButton
                        size="small"
                        fill="outline"
                        onClick={() => tambahMenu(item.menu)}
                      >
                        +
                      </IonButton>
                    </div>
                  </div>
                </div>
              ))
            )}

            <h3>Subtotal: {formatRupiah(subtotal)}</h3>

            <p>Nomor Meja</p>
            <IonSelect
              value={meja}
              interface="popover"
              onIonChange={(e) => setMeja(Number(e.detail.value))}
              placeholder="Pilih meja"
            >
              {Array.from({ length: 10 }, (_, i) => (
                <IonSelectOption key={i + 1} value={i + 1}>
                  Meja {i + 1}
                </IonSelectOption>
              ))}
            </IonSelect>

            <p>Metode Pembayaran</p>
            <IonSelect
              value={pembayaran}
              interface="popover"
              onIonChange={(e) => setPembayaran(e.detail.value)}
            >
              <IonSelectOption value="Tunai">Tunai</IonSelectOption>
              <IonSelectOption value="QRIS">QRIS</IonSelectOption>
            </IonSelect>

            <IonButton
              expand="block"
              className="ion-margin-top"
              onClick={buatPesanan}
              disabled={proses || keranjang.length === 0}
            >
              {proses ? <IonSpinner name="crescent" /> : 'Buat Pesanan'}
            </IonButton>
          </section>
        </div>

        <IonToast
          isOpen={tampilToast}
          message={pesan}
          duration={3000}
          onDidDismiss={() => setTampilToast(false)}
        />
      </IonContent>
    </IonPage>
  );
};

export default Menu;
