import React, { useEffect, useState } from 'react';
import './Preloader.css';

export default function Preloader() {
  const [phase, setPhase] = useState('loading');
  useEffect(() => {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
    let complete = document.readyState === 'complete';
    let minimum = reduced;
    let exiting = false;
    let remove;
    const finish = () => {
      if (!complete || !minimum || exiting) return;
      exiting = true; setPhase('leaving');
      remove = setTimeout(() => setPhase('done'), reduced ? 0 : 200);
    };
    const loaded = () => { complete = true; finish(); };
    window.addEventListener('load', loaded);
    const timer = setTimeout(() => { minimum = true; finish(); }, 0);
    const fallback = setTimeout(() => { complete = true; minimum = true; finish(); }, 1200);
    return () => { clearTimeout(timer); clearTimeout(fallback); clearTimeout(remove); window.removeEventListener('load', loaded); };
  }, []);
  if (phase === 'done') return null;
  return <div className={`studio-preloader ${phase}`} role="status" aria-label="Opening Shen Tattoo Studio"><div className="preloader-art" aria-hidden="true"><svg viewBox="0 0 160 160" fill="none"><circle className="preloader-orbit" cx="80" cy="80" r="64"/><path className="preloader-ink" d="M80 18 92 60 125 40 103 76 142 80 103 88 122 123 88 103 80 142 72 103 38 123 57 88 18 80 57 72 35 40 68 60Z"/><path className="preloader-needle" d="m62 66 29-10 7 19-29 10zM75 84l8 24 9-3-8-24M79 108l-4 14M58 65l5-2m28-10 5-2"/></svg></div><span className="preloader-wordmark" aria-hidden="true">SHEN</span><span className="preloader-subtitle" aria-hidden="true">TATTOO STUDIO</span><div className="preloader-line" aria-hidden="true"><span/></div><span className="preloader-note" aria-hidden="true">EVERY STORY STARTS WITH A LINE.</span></div>;
}
