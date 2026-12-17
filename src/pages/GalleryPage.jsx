import usePageMotion from '../hooks/usePageMotion';
import './GalleryPage.css';
import React, { useEffect, useRef, useState } from 'react';
import { asset } from '../data/studio';
import workData from '../work-data.json';
import WorkImage from '../components/WorkImage';

export default function GalleryPage() {
  usePageMotion();
  const [filter, setFilter] = useState('All work');
  const [active, setActive] = useState(null);
  const modal = useRef(null);
  
  useEffect(() => { if (active) modal.current?.showModal(); else modal.current?.close(); }, [active]);
  return <main className="all-work-page"><header className="all-work-heading"><p className="eyebrow">THE SHEN PORTFOLIO</p><h1>Art that stays.<br/><em>Explore the work.</em></h1><p>Tattoos and piercing, individual expressions.</p></header><div className="gallery-tabs" aria-label="Filter work">{['All work', 'Tattoo', 'Piercing'].map(type => <button key={type} aria-pressed={filter === type} onClick={() => setFilter(type)}>{type}</button>)}</div><div className="all-work-grid">{workData.filter(item => filter === 'All work' || filter === item.type).map((item, i) => <button className="all-work-piece" key={item.file} onClick={() => setActive(item)} aria-label={`View tattoo photograph ${i + 1}`}><WorkImage file={item.file} alt={`Shen tattoo portfolio photograph ${i + 1}`}/><span aria-hidden="true">↗</span></button>)}</div><a className="text-link dark-link" href="https://wa.me/94769969918" target="_blank" rel="noreferrer">Discuss your next piece ↗</a><dialog className="lightbox" ref={modal} onCancel={() => setActive(null)} onClick={e => { if(e.target === modal.current) setActive(null); }}><button className="close" onClick={() => setActive(null)} aria-label="Close photograph">×</button>{active && <img src={asset(active.file)} alt="Tattoo portfolio enlarged photograph"/>}</dialog></main>;
}