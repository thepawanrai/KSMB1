import {createRoot} from 'react-dom/client';
import '../public_html/assets/css/style.css';
import '../public_html/assets/css/responsive.css';
import App from './App.tsx';

createRoot(document.getElementById('root')!).render(<App />);
