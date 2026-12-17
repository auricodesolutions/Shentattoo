import React, { useEffect, useRef, useState } from 'react';

import Hero from '../components/Hero';
import Showcase from '../components/Showcase';
import About from '../components/About';
import Reviews from '../components/Reviews';
import Services from '../components/Services';
import FeaturedCollection from '../components/FeaturedCollection';
import FAQ from '../components/FAQ';
import Contact from '../components/Contact';
import Footer from '../components/Footer';
import WhatsAppButton from '../components/WhatsAppButton';
import ImageLightbox from '../components/ImageLightbox';
import BookingDialog from '../components/BookingDialog';

export default function HomePage() {
  const [menu, setMenu] = useState(false);
  const [selected, setSelected] = useState(null);
  const [booking, setBooking] = useState(false);

  const dialog = useRef(null);
  const bookingDialog = useRef(null);
  useEffect(() => {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => entry.target.classList.toggle('visible', entry.isIntersecting));
    }, { threshold: 0.06 });
    document.querySelectorAll('.footer-top, .footer-bottom').forEach(el => el.classList.add('reveal'));
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    return () => observer.disconnect();
  }, []);
  useEffect(() => { if (selected) dialog.current?.showModal(); else dialog.current?.close(); }, [selected]);
  useEffect(() => { if (booking) bookingDialog.current?.showModal(); else bookingDialog.current?.close(); }, [booking]);
  useEffect(() => { document.body.style.overflow = (booking || selected || menu) ? 'hidden' : ''; return () => { document.body.style.overflow = ''; }; }, [booking, selected, menu]);
  function book(event) {
    event.preventDefault();
    const data = new FormData(event.currentTarget);
    const message = `Hi Shen Tattoo Studio! I'd like a consultation.\nName: ${data.get('name')}\nService: ${data.get('service')}\nPreferred date: ${data.get('date')}\nMy idea: ${data.get('idea')}`;
    window.location.assign(`https://wa.me/94769969918?text=${encodeURIComponent(message)}`);
  }
  const openBooking = () => window.location.assign('/booking/');
  useEffect(() => {
    const open = () => setBooking(true);
    window.addEventListener('shen:open-booking', open);
    return () => window.removeEventListener('shen:open-booking', open);
  }, []);
  return <>

    
    <main id="main">
      <Hero/>
      <Showcase onSelect={setSelected}/>
      <About/>
      <FeaturedCollection/>
      <Services onBook={openBooking}/>
      <Reviews/>
      <FAQ/>
      <Contact/>
    </main>
    <Footer/>
    <WhatsAppButton/>
    <ImageLightbox dialogRef={dialog} selected={selected} onClose={() => setSelected(null)}/>
    <BookingDialog dialogRef={bookingDialog} onClose={() => setBooking(false)} onSubmit={book}/>
  </>;
}



