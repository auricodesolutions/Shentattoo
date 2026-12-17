import './Services.css';
import React from 'react';
import Arrow from './Arrow';

export default function Services({ onBook }) {
  return (
    <section className="services section" id="services" aria-labelledby="services-heading">
        <div className="services-heading reveal"><p className="eyebrow">MADE FOR YOUR EXPRESSION</p><h2 id="services-heading">Our <em>services.</em></h2><p>Tattoos and piercings, with jewellery and aftercare available to buy at the studio.</p></div>
        <div className="services-grid">
          <article className="service-card reveal"><svg viewBox="0 0 64 64" fill="none" stroke="currentColor" strokeWidth="1.8" aria-hidden="true"><path d="m15 20 27-9 5 15-27 9zM12 19l5-2m27-8 5-2M25 34l7 17 8-3-7-17M23 51l-5 9m9-12-4 3M42 28l9 7 5-6-10-7M22 22l17-5m-15 12 17-6"/></svg><h3>Tattoo</h3><p>Your idea, brought to life in ink. Explore custom designs, fine line, black and grey, colour, and cover-up consultations with the studio.</p><span className="service-tags">CUSTOM DESIGNS · PERSONAL EXPRESSION</span><button className="text-link" onClick={onBook}>Discuss your tattoo <Arrow/></button></article>
          <article className="service-card reveal"><svg viewBox="0 0 64 64" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" aria-hidden="true"><path d="M20 25c-2-12 5-20 15-20 13 0 20 10 17 21-2 8-8 10-11 15-3 5-3 16-13 16-7 0-10-5-10-10M27 25c-1-6 2-11 8-11 7 0 11 6 9 12-1 5-8 6-9 12M26 34c5-3 9 1 7 5"/><circle cx="21" cy="44" r="7"/><path d="M15 47c-6 5-4 13 3 13 5 0 8-4 7-8"/></svg><h3>Piercing</h3><p>A small detail with its own character. Talk to us about your preferred placement, jewellery options, and what to expect from your piercing session.</p><span className="service-tags">BODY PIERCING · INDIVIDUAL STYLE</span><button className="text-link" onClick={onBook}>Discuss your piercing <Arrow/></button></article>
          <article className="service-card reveal"><svg viewBox="0 0 64 64" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true"><path d="m23 9 9-5 9 5-9 12zM23 9l9 12 9-12M32 21v5"/><circle cx="32" cy="43" r="17"/><path d="M21 43a11 11 0 0 1 11-11"/></svg><h3>Jewellery</h3><p>Piercing jewellery is also available to buy at the studio. Browse the collection, then visit us to choose a piece and ask about sizing and fit.</p><span className="service-tags">PIERCING JEWELLERY · IN-STUDIO PURCHASE</span><a className="text-link" href="/shop/">View jewellery <Arrow/></a></article>
          <article className="service-card reveal"><svg viewBox="0 0 64 64" fill="none" stroke="currentColor" strokeWidth="1.8" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true"><path d="M24 8h16v10H24zM28 8V4h8v4M24 18l-5 9v29a4 4 0 0 0 4 4h18a4 4 0 0 0 4-4V27l-5-9M19 30h26M19 50h26M32 35v10M27 40h10"/></svg><h3>Aftercare</h3><p>Tattoo and piercing aftercare products are available to buy at the studio. Ask us about available products and care guidance for your tattoo or piercing.</p><span className="service-tags">TATTOO &amp; PIERCING · AFTERCARE SUPPORT</span><a className="text-link" href="/shop/piercing-care/">View aftercare <Arrow/></a></article>
        </div>
      </section>
  );
}
