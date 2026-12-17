import './Hero.css';
import React, { useEffect, useState } from 'react';
import { asset, instagram } from '../data/studio';
import Arrow from './Arrow';

const previews = ['gallery/hand.jpeg.webp', 'gallery/legTattoo (1).jpeg.webp', 'gallery/neckTattoo (2).jpeg.webp', 'gallery/watercolor.jpeg.webp', 'gallery/handTatto.jpg.webp', 'gallery/img10.jpeg.webp'];

export default function Hero() {
  const [preview, setPreview] = useState(0);
  const [paused, setPaused] = useState(false);
  useEffect(() => {
    const preference = matchMedia('(prefers-reduced-motion: reduce)');
    let timer;
    const configure = () => {
      clearInterval(timer);
      if (!paused && !preference.matches) timer = setInterval(() => {
        if (!document.hidden) setPreview(value => (value + 1) % previews.length);
      }, 2000);
    };
    configure(); preference.addEventListener('change', configure);
    return () => { clearInterval(timer); preference.removeEventListener('change', configure); };
  }, [paused]);
  return (
    <section className="portfolio-hero" id="home" aria-labelledby="hero-title">
        <div className="portfolio-grain" aria-hidden="true"/>
        <div className="portfolio-social"><a href={instagram} target="_blank" rel="noreferrer">INSTAGRAM ↗</a><a href="tel:+94769969918">+94 76 996 9918</a><span>BY APPOINTMENT</span></div>
        <p className="portfolio-manifesto">EVERY LINE HAS A PURPOSE.<br/>EVERY PIECE TELLS A STORY.<br/><span>LET’S MAKE YOURS PERMANENT.</span></p>
        <div className="portfolio-title-echo" aria-hidden="true">SHEN<span>TATTOO</span></div>
        <h1 id="hero-title" className="portfolio-title">SHEN<span>TATTOO</span></h1>
        <div className="portfolio-portrait"><img src={asset('hero-tattoo-cutout.png.webp')} alt="Tattooed woman with butterflies, in black and white" fetchPriority="high" width="1024" height="1536" decoding="async"/>

        </div>
        <div className="portfolio-nameplate"><span>ART ON SKIN.</span><em>Made for you.</em></div>
        <a className="portfolio-work" href="#showcase" onMouseEnter={() => setPaused(true)} onMouseLeave={() => setPaused(false)} onFocus={() => setPaused(true)} onBlur={() => setPaused(false)}><span>EXPLORE THE WORK <Arrow/></span><div>{previews.map((file, i) => <img key={file} className={i === preview ? 'hero-preview-image active' : 'hero-preview-image'} src={asset(file)} alt="" aria-hidden="true" loading="lazy" decoding="async"/>)}<span className="portfolio-work-caption">SELECTED PIECES / 01—06</span></div></a>
        <a className="portfolio-scroll" href="#showcase">EXPLORE THE PORTFOLIO <span>↓</span></a>
      </section>
  );
}
