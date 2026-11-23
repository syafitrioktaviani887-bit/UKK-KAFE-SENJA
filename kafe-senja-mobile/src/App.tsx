
import React from 'react';
import { IonApp, IonRouterOutlet, setupIonicReact } from '@ionic/react';
import { IonReactRouter } from '@ionic/react-router';
import { Navigate, Route } from 'react-router-dom';

import Home from './pages/Home';
import Menu from './pages/menu';
import Pesanan from './pages/pesanan';
import Profil from './pages/profile';
import Login from './pages/login';
import Register from './pages/register';
import LupaPassword from './pages/lupa-password';
import RiwayatPesanan from './pages/riwayat-pesanan';

import '@ionic/react/css/core.css';
import '@ionic/react/css/normalize.css';
import '@ionic/react/css/structure.css';
import '@ionic/react/css/typography.css';
import '@ionic/react/css/padding.css';
import '@ionic/react/css/float-elements.css';
import '@ionic/react/css/text-alignment.css';
import '@ionic/react/css/text-transformation.css';
import '@ionic/react/css/flex-utils.css';
import '@ionic/react/css/display.css';
import '@ionic/react/css/palettes/dark.system.css';

import './theme/variables.css';

setupIonicReact();

const HalamanTerproteksi: React.FC<{ children: React.ReactNode }> = ({ children }) => {
  const token = localStorage.getItem('token_pelanggan');

  if (!token) {
    return <Navigate to="/login" replace />;
  }

  return <>{children}</>;
};

const App: React.FC = () => (
  <IonApp>
    <IonReactRouter>
      <IonRouterOutlet>
        <Route path="/login" element={<Login />} />
        <Route path="/register" element={<Register />} />
        <Route path="/lupa-password" element={<LupaPassword />} />

        <Route path="/home" element={<Home />} />
        <Route path="/menu" element={<Menu />} />

        <Route
          path="/pesanan"
          element={<HalamanTerproteksi><Pesanan /></HalamanTerproteksi>}
        />

        <Route
          path="/profil"
          element={<HalamanTerproteksi><Profil /></HalamanTerproteksi>}
        />

        <Route
          path="/riwayat-pesanan"
          element={<HalamanTerproteksi><RiwayatPesanan /></HalamanTerproteksi>}
        />

        <Route path="/" element={<Navigate to="/login" replace />} />
      </IonRouterOutlet>
    </IonReactRouter>
  </IonApp>
);

export default App;
