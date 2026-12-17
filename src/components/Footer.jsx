import './Footer.css';
import React from 'react';
import { instagram } from '../data/studio';

export default function Footer() {
  return (
    <footer><div className="footer-top"><a className="brand" href="#home"><span>SHEN<small>TATTOO STUDIO</small></span></a><p>YOUR STORY. OUR INK. FOREVER ART.</p><a href={instagram} target="_blank" rel="noreferrer">Instagram ↗</a><a href="https://www.facebook.com/share/17uPGLVKVU/" target="_blank" rel="noreferrer">Facebook ↗</a></div><div className="footer-bottom"><span>© {new Date().getFullYear()} Shen Tattoo Studio</span><span className="developer-credit">Developed by <a href="https://auricodesolutions.com" target="_blank" rel="noopener noreferrer">Auricode Solutions ↗</a></span><a href="#home">Back to top ↑</a></div></footer>
  );
}
