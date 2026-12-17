import './WorkImage.css';
import React, { useState } from 'react';
import { asset } from '../data/studio';

export default function WorkImage({ file, alt }) {
  const [loaded, setLoaded] = useState(false);
  return <img className={loaded ? 'work-photo loaded' : 'work-photo'} src={asset(file)} alt={alt} loading="lazy" decoding="async" onLoad={() => setLoaded(true)} onError={e => { e.currentTarget.classList.add('image-unavailable'); e.currentTarget.alt = 'Image unavailable'; }}/ >;
}