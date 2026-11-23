
import { useEffect, useState } from 'react';
import {
  IonContent,
  IonPage,
  IonSpinner,
  IonRefresher,
  IonRefresherContent,
  IonButton,
  IonModal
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

const Pesanan: React.FC = () => {
  const router = useIonRouter();

  const [pesanan, setPesanan] = useState<PesananData[]>([]);
  const [loading, setLoading] = useState(true);
  const [pesanError, setPesanError] = useState('');
  const [struk, setStruk] = useState<PesananData | null>(null);

  const ambilPesanan = async () => {
    try {
      const token = localStorage.getItem('token_pelanggan');

      if (!token) {
        router.push('/login', 'root', 'replace');
        return;
      }

      const response = await fetch(
        `${API_URL}/pelanggan/pesanan-saya`,
        {
          headers: {
            Accept: 'application/json',
            Authorization: `Bearer ${token}`
          }
        }
      );

      const hasil = await response.json();

      if (!response.ok) {
        throw new Error(hasil.message || 'Gagal mengambil pesanan.');
      }

      setPesanan(hasil.data || []);
      setPesanError('');

    } catch (error) {
      setPesanError(
        error instanceof Error ? error.message : 'Terjadi kesalahan.'
      );
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    ambilPesanan();
  }, []);

  const formatRupiah = (angka: number) =>
    new Intl.NumberFormat('id-ID', {
      style: 'currency',
      currency: 'IDR',
      maximumFractionDigits: 0
    }).format(Number(angka));

  const formatTanggal = (tanggal: string) =>
    new Date(tanggal).toLocaleString('id-ID', {
      dateStyle: 'long',
      timeStyle: 'short'
    });

  return (
    <IonPage>
      <IonContent fullscreen>

        <IonRefresher
          slot="fixed"
          onIonRefresh={async (event) => {
            await ambilPesanan();
            event.detail.complete();
          }}
        >
          <IonRefresherContent />
        </IonRefresher>

        <div className="home-container pesanan-page">

          {/* HEADER */}
          <header className="home-header">
            <div>
              <h1>senja.</h1>
              <p>coffee & good days</p>
            </div>
          </header>

          {/* TOMBOL KEMBALI */}
          <IonButton
            fill="outline"
            onClick={() => router.push('/menu', 'back')}
          >
            ← Kembali ke Menu
          </IonButton>

          {/* RIWAYAT PESANAN */}
          <section className="menu-section">

            <div className="section-heading">
              <h2>Riwayat Pesanan</h2>
              <p>Daftar seluruh pesanan kamu.</p>
            </div>

            {loading ? (
              <IonSpinner name="crescent" />

            ) : pesanError ? (
              <div className="menu-card">
                <div className="menu-info">
                  <p>{pesanError}</p>

                  <IonButton
                    fill="outline"
                    onClick={ambilPesanan}
                  >
                    Coba Lagi
                  </IonButton>
                </div>
              </div>

            ) : pesanan.length === 0 ? (
              <div className="menu-card">
                <div className="menu-info">
                  <h3>Belum Ada Pesanan</h3>
                  <p>Pesanan yang kamu buat akan muncul di sini.</p>
                </div>
              </div>

            ) : (
              pesanan.map((item) => (
                <div className="menu-card" key={item.id_pesanan}>
                  <div className="menu-info">

                    <h3>Pesanan #{item.id_pesanan}</h3>

                    <p>{formatTanggal(item.tanggal_pesanan)}</p>
                    <p>Nomor Meja: {item.nomor_meja}</p>

                    <hr />

                    <h3>Detail Menu</h3>

                    {item.detail_pesanans?.map((detail, index) => (
                      <p key={index}>
                        {detail.nama_menu} ({detail.jumlah}x) -{' '}
                        {formatRupiah(detail.subtotal)}
                      </p>
                    ))}

                    <hr />

                    <h3>Rincian Pembayaran</h3>

                    <p>Metode: {item.metode_pembayaran}</p>
                    <p>Subtotal: {formatRupiah(item.subtotal)}</p>
                    <p>Service (5%): {formatRupiah(item.biaya_layanan)}</p>
                    <p>Pajak (10%): {formatRupiah(item.pajak)}</p>

                    <hr />

                    <h3>
                      Total: {formatRupiah(item.total)}
                    </h3>

                    <p>
                      Status Pesanan: <strong>{item.status}</strong>
                    </p>

                    <IonButton
                      expand="block"
                      onClick={() => setStruk(item)}
                    >
                      Lihat Struk
                    </IonButton>

                  </div>
                </div>
              ))
            )}

          </section>
        </div>
      </IonContent>

      {/* MODAL STRUK */}
      <IonModal
        className="struk-modal"
        isOpen={struk !== null}
        onDidDismiss={() => setStruk(null)}
      >
        <IonContent className="ion-padding">
          {struk && (
            <div className="struk-container">

              <div className="struk-header">
                <h1>☕</h1>
                <h2>Kedai Kopi Senja</h2>
                <p>coffee & good days</p>
                <hr />
                <h3>STRUK PEMBAYARAN</h3>
              </div>

              <p>Nomor Pesanan: #{struk.id_pesanan}</p>
              <p>Tanggal: {formatTanggal(struk.tanggal_pesanan)}</p>
              <p>Nomor Meja: {struk.nomor_meja}</p>
              <p>Metode Pembayaran: {struk.metode_pembayaran}</p>

              <hr />

              <h3>Detail Pesanan</h3>

              {struk.detail_pesanans?.map((detail, index) => (
                <div key={index}>
                  <p>{detail.nama_menu}</p>
                  <p>
                    {detail.jumlah} x - {formatRupiah(detail.subtotal)}
                  </p>
                </div>
              ))}

              <hr />

              <h3>Rincian Pembayaran</h3>

              <p>Subtotal: {formatRupiah(struk.subtotal)}</p>
              <p>Service (5%): {formatRupiah(struk.biaya_layanan)}</p>
              <p>Pajak (10%): {formatRupiah(struk.pajak)}</p>

              <hr />

              <h2>
                Total Pembayaran: {formatRupiah(struk.total)}
              </h2>

              <p>Status: {struk.status}</p>

              <hr />

              <div className="struk-footer">
                <p>Terima kasih telah berkunjung!</p>
                <p>Kedai Kopi Senja</p>
              </div>

              <IonButton
                expand="block"
                onClick={() => setStruk(null)}
              >
                Tutup Struk
              </IonButton>

            </div>
          )}
        </IonContent>
      </IonModal>
    </IonPage>
  );
};

export default Pesanan;
