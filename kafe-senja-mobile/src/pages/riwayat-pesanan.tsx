import { useEffect, useState } from 'react';
import {
  IonPage,
  IonContent,
  IonSpinner,
  IonRefresher,
  IonRefresherContent,
  IonModal,
  IonButton,
  IonHeader,
  IonToolbar,
  IonTitle,
  IonButtons,
} from '@ionic/react';
import { useIonRouter } from '@ionic/react';
import API_URL from '../services/api';
import './Home.css';

interface DetailPesanan {
  nama_menu: string;
  jumlah: number;
  subtotal: number;
}

interface PesananData {
  id_pesanan: number;
  nomor_meja: number;
  status: string;
  metode_pembayaran: string;
  subtotal: number;
  biaya_layanan: number;
  pajak: number;
  total: number;
  tanggal_pesanan: string;
  detail_pesanans: DetailPesanan[];
}

const RiwayatPesanan: React.FC = () => {
  const router = useIonRouter();

  const [pesanan, setPesanan] = useState<PesananData[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [strukTerpilih, setStrukTerpilih] =
    useState<PesananData | null>(null);

  const formatRupiah = (angka: number) => {
    return new Intl.NumberFormat('id-ID', {
      style: 'currency',
      currency: 'IDR',
      minimumFractionDigits: 0,
    }).format(angka);
  };

  const formatTanggal = (tanggal: string) => {
    return new Date(tanggal).toLocaleString('id-ID', {
      dateStyle: 'long',
      timeStyle: 'short',
    });
  };

  const ambilPesanan = async () => {
    const token = localStorage.getItem('token_pelanggan');

    if (!token) {
      router.push('/login', 'root', 'replace');
      return;
    }

    setLoading(true);
    setError('');

    try {
      const response = await fetch(
        `${API_URL}/pelanggan/pesanan-saya`,
        {
          method: 'GET',
          headers: {
            Authorization: `Bearer ${token}`,
            Accept: 'application/json',
          },
        }
      );

      const teksRespons = await response.clone().text();

      console.log('Status API Riwayat:', response.status);
      console.log('Respons API Riwayat:', teksRespons);

      let hasil: any;

      try {
        hasil = JSON.parse(teksRespons);
      } catch {
        throw new Error('Respons server bukan format JSON.');
      }

      if (!response.ok) {
        throw new Error(
          hasil.message ||
          hasil.errors?.token?.[0] ||
          hasil.errors?.pesanan?.[0] ||
          `Gagal mengambil riwayat. Status: ${response.status}`
        );
      }

      const dataPesanan = Array.isArray(hasil)
        ? hasil
        : hasil.data;

      setPesanan(Array.isArray(dataPesanan) ? dataPesanan : []);

    } catch (err) {
      console.error('Error Riwayat Pesanan:', err);

      setError(
        err instanceof Error
          ? err.message
          : 'Terjadi kesalahan saat mengambil pesanan.'
      );
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    ambilPesanan();
  }, []);

  const refreshPesanan = async (event: CustomEvent) => {
    await ambilPesanan();
    event.detail.complete();
  };

  return (
    <IonPage>
      <IonContent fullscreen>
        <IonRefresher
          slot="fixed"
          onIonRefresh={refreshPesanan}
        >
          <IonRefresherContent />
        </IonRefresher>

        <div className="home-container pesanan-page">

          <div className="home-header">
            <h2>Riwayat Pesanan</h2>
            <p>Daftar pesanan kamu di Kedai Kopi Senja</p>
          </div>

          <IonButton
            expand="block"
            fill="outline"
            onClick={() => router.push('/menu', 'back')}
          >
            ← Kembali ke Menu
          </IonButton>

          {loading && (
            <div style={{ textAlign: 'center', padding: '30px' }}>
              <IonSpinner name="crescent" />
              <p>Memuat riwayat pesanan...</p>
            </div>
          )}

          {!loading && error && (
            <div className="menu-section">
              <p>{error}</p>

              <IonButton onClick={ambilPesanan}>
                Coba Lagi
              </IonButton>
            </div>
          )}

          {!loading && !error && pesanan.length === 0 && (
            <div className="menu-section">
              <h3>Belum Ada Pesanan</h3>
              <p>Kamu belum memiliki riwayat pesanan.</p>
            </div>
          )}

          {!loading && !error && pesanan.map((item) => (
            <div className="menu-card" key={item.id_pesanan}>
              <div className="menu-info">
                <h3>Pesanan #{item.id_pesanan}</h3>

                <p>Nomor Meja: {item.nomor_meja}</p>

                <p>
                  Tanggal: {formatTanggal(item.tanggal_pesanan)}
                </p>

                <p>
                  Metode Pembayaran: {item.metode_pembayaran}
                </p>

                <p>
                  Status: <strong>{item.status}</strong>
                </p>

                <div>
                  <h4>Detail Menu</h4>

                  {item.detail_pesanans?.map((detail, index) => (
                    <p key={index}>
                      {detail.nama_menu} x {detail.jumlah}
                      {' — '}
                      {formatRupiah(detail.subtotal)}
                    </p>
                  ))}
                </div>

                <h3>Total: {formatRupiah(item.total)}</h3>

                <IonButton
                  expand="block"
                  onClick={() => setStrukTerpilih(item)}
                >
                  Lihat Struk
                </IonButton>
              </div>
            </div>
          ))}
        </div>

        <IonModal
          isOpen={strukTerpilih !== null}
          onDidDismiss={() => setStrukTerpilih(null)}
          className="struk-modal"
        >
          <IonHeader>
            <IonToolbar>
              <IonTitle>Struk Pesanan</IonTitle>

              <IonButtons slot="end">
                <IonButton
                  onClick={() => setStrukTerpilih(null)}
                >
                  Tutup
                </IonButton>
              </IonButtons>
            </IonToolbar>
          </IonHeader>

          <IonContent>
            {strukTerpilih && (
              <div className="struk-container">
                <h2>Kedai Kopi Senja</h2>
                <p>Struk Pembelian</p>
                <hr />

                <p>
                  Nomor Pesanan: #{strukTerpilih.id_pesanan}
                </p>

                <p>
                  Nomor Meja: {strukTerpilih.nomor_meja}
                </p>

                <p>
                  Tanggal: {formatTanggal(
                    strukTerpilih.tanggal_pesanan
                  )}
                </p>

                <p>
                  Pembayaran: {strukTerpilih.metode_pembayaran}
                </p>

                <p>Status: {strukTerpilih.status}</p>

                <hr />
                <h3>Detail Pesanan</h3>

                {strukTerpilih.detail_pesanans?.map(
                  (detail, index) => (
                    <p key={index}>
                      {detail.nama_menu} x {detail.jumlah}
                      {' — '}
                      {formatRupiah(detail.subtotal)}
                    </p>
                  )
                )}

                <hr />

                <p>
                  Subtotal: {formatRupiah(strukTerpilih.subtotal)}
                </p>

                <p>
                  Biaya Layanan: {formatRupiah(
                    strukTerpilih.biaya_layanan
                  )}
                </p>

                <p>
                  Pajak: {formatRupiah(strukTerpilih.pajak)}
                </p>

                <h3>
                  Total: {formatRupiah(strukTerpilih.total)}
                </h3>

                <p>Terima kasih telah memesan!</p>
              </div>
            )}
          </IonContent>
        </IonModal>
      </IonContent>
    </IonPage>
  );
};

export default RiwayatPesanan;
