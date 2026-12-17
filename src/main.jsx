import React from 'react';
import { createRoot } from 'react-dom/client';
import 'lenis/dist/lenis.css';
import './style.css';
import Preloader from './components/Preloader';
import Navbar from './components/Navbar';
import SmoothScroll from './components/SmoothScroll';
import HomePage from './pages/HomePage';
import GalleryPage from './pages/GalleryPage';
import ReviewsPage from './pages/ReviewsPage';
import BookingPage from './pages/BookingPage';
import ShopPage from './pages/ShopPage';

import ProductPage from './pages/ProductPage';
import NotFoundPage from './pages/NotFoundPage';
import { applySeo } from './seo';

import { products } from './data/products';
import { clientReviews } from './data/reviews';
import workData from './work-data.json';
clientReviews.splice(0, clientReviews.length);
try {
  const base = (import.meta.env.VITE_API_BASE_URL || '').replace(/\/$/, '');
  const response = await fetch(base + '/api/content.php', { signal: AbortSignal.timeout(5000) });
  if (!response.ok) throw new Error('Content unavailable');
  const data = await response.json();
  if (Array.isArray(data.collection)) products.splice(0, products.length, ...data.collection.map(item => ({ ...item, id: item.slug })));
  if (Array.isArray(data.testimonials)) clientReviews.splice(0, clientReviews.length, ...data.testimonials);
  if (Array.isArray(data.portfolio)) workData.splice(0, workData.length, ...data.portfolio);
  window.studioAbout = data.about;
} catch { /* Keep the bundled content available when the PHP backend is offline. */ }
const path = window.location.pathname;
applySeo(products.find(product => '/shop/' + product.id + '/' === path));
const normalizedPath = path.endsWith('/') ? path : path + '/';
const productRoute = /^\/shop\/[^/]+\/$/.test(normalizedPath);
const productExists = products.some(product => '/shop/' + product.id + '/' === normalizedPath);
const Page = productRoute ? (productExists ? ProductPage : NotFoundPage) : ({'/':HomePage,'/work/':GalleryPage,'/shop/':ShopPage,'/reviews/':ReviewsPage,'/booking/':BookingPage}[normalizedPath] || NotFoundPage);
if(Page === NotFoundPage){document.title='Page not found | Shen Tattoo Studio';const robots=document.querySelector('meta[name="robots"]');if(robots)robots.content='noindex,follow';}

createRoot(document.getElementById('root')).render(<>
  <a href="#main-content" className="skip">Skip to content</a>
  <SmoothScroll/>
  <Preloader/>
  <Navbar/>
  <div id="main-content" tabIndex="-1"><Page/></div>
</>);


