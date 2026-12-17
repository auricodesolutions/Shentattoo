import './Showcase.css';
import React from 'react';
import Arrow from './Arrow';
import WorkImage from './WorkImage';
import workData from '../work-data.json';

export default function Showcase({ onSelect }) {
  return (
    <section className="showcase section" id="showcase" aria-labelledby="showcase-title">
        <div className="showcase-pin">
        <div className="showcase-heading reveal"><p className="eyebrow">THE PORTFOLIO</p><h2 id="showcase-title">Art on skin.<br/><em>Stories that stay.</em></h2></div>
        <div className="showcase-viewport"><div className="showcase-grid">{workData.filter(item => item.pinned).map(item => [item.file, item.title || item.type]).slice(0, 8).map(([file, title], i) => <button className={`showcase-piece showcase-piece-${i % 4} reveal`} key={file} onClick={() => onSelect({ file, title, type: 'Shen Tattoo Studio' })} aria-label={`View ${title.toLowerCase()}`}><WorkImage file={file} alt={title}/><span className="showcase-piece-caption"><span>{title}</span><span aria-hidden="true">↗</span></span></button>)}</div></div>
        <div className="showcase-end reveal"><a className="text-link dark-link" href="/work/">View all artworks <Arrow/></a></div>

        </div>
      </section>
  );
}
