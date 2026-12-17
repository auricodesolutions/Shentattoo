import './Contact.css';
import React from 'react';
import { asset, instagram } from '../data/studio';
import Arrow from './Arrow';

export default function Contact() {
  return (
    <section className="studio-contact" id="contact" aria-labelledby="contact-heading">
        <img className="contact-backdrop" src={asset('about/Shop.jpeg.webp')} alt="" loading="lazy"/>
        <div className="contact-shade"/>
        <div className="contact-inner">
          <div className="contact-title reveal"><p className="eyebrow">COME FIND US</p><h2 id="contact-heading">Let’s talk <em>ink.</em></h2><p>Your next story starts with a conversation.</p></div>
          <div className="contact-layout">
            <div className="contact-info reveal"><h3>Visit the studio</h3><a href="https://www.google.com/maps/search/?api=1&query=Shen+Tattoo+Studio+Panadura" target="_blank" rel="noreferrer"><span aria-hidden="true">↗</span><span>03 Horana Road<br/>Panadura 12500, Sri Lanka</span></a><a href="tel:+94769969918"><span aria-hidden="true">↗</span><span>+94 76 996 9918</span></a><a href="mailto:K.k.shehanperera@gmail.com"><span aria-hidden="true">✉</span><span>K.k.shehanperera@gmail.com</span></a><div className="contact-hours"><h3>Opening hours</h3><p><span>Monday – Sunday</span><span>10:30 am – 9:00 pm</span></p><small>Get in touch to arrange your session.</small></div></div>
            <div className="contact-socials reveal"><h3>Follow the artistry</h3><a href={instagram} target="_blank" rel="noreferrer">Instagram <Arrow/></a><a href="https://www.facebook.com/share/17uPGLVKVU/" target="_blank" rel="noreferrer">Facebook <Arrow/></a><a href="https://www.tiktok.com/@shentattoostudio" target="_blank" rel="noreferrer">TikTok <Arrow/></a><a href="https://wa.me/94769969918" target="_blank" rel="noreferrer">WhatsApp <Arrow/></a><p>Fresh work, studio moments,<br/>and the stories behind the ink.</p></div>
            <div className="contact-map real-map reveal">
              <iframe title="Interactive map of the Panadura area" src="https://www.openstreetmap.org/export/embed.html?bbox=79.8906%2C6.7032%2C79.9246%2C6.7232&layer=mapnik" loading="lazy" referrerPolicy="no-referrer-when-downgrade" allowFullScreen/>
              <p className="map-area-note">Panadura area · Use directions for the studio location</p>
              <a className="map-direction" href="https://www.google.com/maps/search/?api=1&query=Shen+Tattoo+Studio+Panadura" target="_blank" rel="noopener noreferrer">GET DIRECTIONS <Arrow/></a>
            </div>
          </div>
        </div>
      </section>
  );
}
