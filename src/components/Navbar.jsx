import './Navbar.css';
import React, { useEffect, useState } from 'react';
import { asset } from '../data/studio';
import Arrow from './Arrow';

export default function Navbar({ onBook }) {
  const [open, setOpen] = useState(false);
  useEffect(() => {
    if (open) requestAnimationFrame(() => document.querySelector('#main-navigation a')?.focus());
    const previous = document.body.style.overflow;
    if (open) document.body.style.overflow = 'hidden';
    const escape = event => { if (event.key === 'Escape') { setOpen(false); document.querySelector('.menu-toggle')?.focus(); }
      if (open && event.key === 'Tab') { const nodes=[...document.querySelectorAll('#main-navigation a, .menu-toggle')]; const first=nodes[0], last=nodes[nodes.length-1]; if(event.shiftKey && document.activeElement===first){event.preventDefault();last.focus();} else if(!event.shiftKey && document.activeElement===last){event.preventDefault();first.focus();} } };
    document.addEventListener('keydown', escape);
    return () => { document.body.style.overflow = previous; document.removeEventListener('keydown', escape); };
  }, [open]);
  return <header className="header page-header"><a className="brand" href="/" aria-label="Shen Tattoo Studio home"><img src={asset('logo.jpg.webp')} alt=""/><span>SHEN<small>TATTOO STUDIO</small></span></a><nav className={open ? 'nav open' : 'nav'} id="main-navigation" aria-label="Main navigation">{[['Home','/'],['Portfolio','/work/'],['The artist','/#studio'],['Collection','/shop/'],['Services','/#services'],['Reviews','/#reviews']].map(([label, href]) => <a key={href} href={href} onClick={() => setOpen(false)} aria-current={window.location.pathname === href ? 'page' : undefined}>{label}</a>)}<a className="button nav-book" href="/booking/" onClick={() => setOpen(false)}>Book a session <Arrow/></a></nav><button className="menu-toggle" onClick={() => setOpen(!open)} aria-controls="main-navigation" aria-expanded={open} aria-label={open ? 'Close navigation' : 'Open navigation'}><span>{open ? 'Close' : 'Menu'}</span><span className={open ? 'menu-icon is-open' : 'menu-icon'} aria-hidden="true"><i/><i/></span></button></header>;
}


