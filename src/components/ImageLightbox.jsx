import './ImageLightbox.css';
import React from 'react';
import { asset } from '../data/studio';

export default function ImageLightbox({ dialogRef, selected, onClose }) {
  return (
    <dialog className="lightbox" ref={dialogRef} onCancel={() => onClose()} onClick={e => { if (e.target === dialogRef.current) onClose(); }}><button className="close" onClick={() => onClose()} aria-label="Close image">×</button>{selected && <><img src={asset(selected.file)} alt={selected.title}/><p>{selected.title} <span>{selected.type}</span></p></>}</dialog>
  );
}
